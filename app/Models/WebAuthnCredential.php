<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WebAuthnCredential extends Model
{
    protected $table = 'webauthn_credentials';

    protected $fillable = [
        'user_id', 'credential_id', 'public_key', 'sign_count',
        'device_name', 'aaguid', 'is_active', 'last_used_at',
    ];

    protected $casts = [
        'sign_count'  => 'integer',
        'is_active'   => 'boolean',
        'last_used_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function recordUsed(int $newSignCount): void
    {
        $this->update([
            'sign_count'  => $newSignCount,
            'last_used_at' => now(),
        ]);
    }
}
