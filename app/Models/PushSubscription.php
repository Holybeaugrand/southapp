<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PushSubscription extends Model
{
    protected $fillable = [
        'user_id',
        'device_token',
        'endpoint',
        'p256dh_key',
        'auth_key',
        'content_encoding',
        'device_name',
        'browser',
        'platform',
        'user_agent',
        'last_notification_id',
        'last_seen_at',
        'last_sent_at',
        'last_error_at',
        'last_error',
        'expires_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'last_seen_at' => 'datetime',
            'last_sent_at' => 'datetime',
            'last_error_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function markDelivered(): void
    {
        $this->forceFill([
            'last_seen_at' => now(),
        ])->save();
    }

    public function pushPayload(): array
    {
        return [
            'endpoint' => $this->endpoint,
            'expirationTime' => $this->expires_at?->getTimestampMs(),
            'keys' => [
                'p256dh' => $this->p256dh_key,
                'auth' => $this->auth_key,
            ],
        ];
    }

    public function deviceLabel(): string
    {
        return $this->device_name
            ?: trim(collect([$this->browser, $this->platform])->filter()->implode(' · '));
    }
}
