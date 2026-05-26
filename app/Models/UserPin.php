<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Hash;

class UserPin extends Model
{
    protected $fillable = [
        'user_id', 'pin_hash', 'is_enabled', 'pin_length',
        'attempts', 'locked_until', 'last_used_at',
    ];

    protected $casts = [
        'is_enabled'   => 'boolean',
        'pin_length'   => 'integer',
        'attempts'     => 'integer',
        'locked_until' => 'datetime',
        'last_used_at' => 'datetime',
    ];

    protected $hidden = ['pin_hash'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isLocked(): bool
    {
        return $this->locked_until && $this->locked_until->isFuture();
    }

    public function verify(string $pin): bool
    {
        return Hash::check($pin, $this->pin_hash);
    }

    public function recordSuccess(): void
    {
        $this->update([
            'attempts'     => 0,
            'locked_until' => null,
            'last_used_at' => now(),
        ]);
    }

    public function recordFailure(): void
    {
        $attempts = $this->attempts + 1;
        $data = ['attempts' => $attempts];

        if ($attempts >= 5) {
            $data['locked_until'] = now()->addMinutes(15);
            $data['attempts']     = 0;
        }

        $this->update($data);
    }

    public static function setForUser(User $user, string $pin, int $length = 6): self
    {
        return static::updateOrCreate(
            ['user_id' => $user->id],
            [
                'pin_hash'   => Hash::make($pin),
                'is_enabled' => true,
                'pin_length' => $length,
                'attempts'   => 0,
                'locked_until' => null,
            ]
        );
    }
}
