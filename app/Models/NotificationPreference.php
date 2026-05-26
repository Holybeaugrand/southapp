<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationPreference extends Model
{
    protected $fillable = [
        'user_id',
        'push_enabled',
        'sound_enabled',
        'badge_enabled',
        'preview_enabled',
        'inquiry_alerts_enabled',
        'listing_alerts_enabled',
        'system_alerts_enabled',
        'marketing_alerts_enabled',
        'quiet_hours_enabled',
        'quiet_hours_start',
        'quiet_hours_end',
    ];

    protected function casts(): array
    {
        return [
            'push_enabled' => 'boolean',
            'sound_enabled' => 'boolean',
            'badge_enabled' => 'boolean',
            'preview_enabled' => 'boolean',
            'inquiry_alerts_enabled' => 'boolean',
            'listing_alerts_enabled' => 'boolean',
            'system_alerts_enabled' => 'boolean',
            'marketing_alerts_enabled' => 'boolean',
            'quiet_hours_enabled' => 'boolean',
        ];
    }

    public static function defaults(): array
    {
        return [
            'push_enabled' => true,
            'sound_enabled' => true,
            'badge_enabled' => true,
            'preview_enabled' => true,
            'inquiry_alerts_enabled' => true,
            'listing_alerts_enabled' => true,
            'system_alerts_enabled' => true,
            'marketing_alerts_enabled' => false,
            'quiet_hours_enabled' => false,
            'quiet_hours_start' => '22:00',
            'quiet_hours_end' => '07:00',
        ];
    }

    public static function forUser(User $user): self
    {
        return $user->notificationPreferences()->firstOrCreate(
            ['user_id' => $user->id],
            self::defaults()
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function allowsType(string $type): bool
    {
        return match (true) {
            str_starts_with($type, 'listing') => $this->listing_alerts_enabled,
            $type === 'inquiry' || str_contains($type, 'inquiry') => $this->inquiry_alerts_enabled,
            $type === 'marketing' => $this->marketing_alerts_enabled,
            $type === 'system' || str_contains($type, 'system') => $this->system_alerts_enabled,
            default => true,
        };
    }

    public function allowsPushFor(Notification $notification): bool
    {
        return $this->allowsType($notification->type);
    }

    public function isWithinQuietHours(?Carbon $at = null): bool
    {
        if (! $this->quiet_hours_enabled || ! $this->quiet_hours_start || ! $this->quiet_hours_end) {
            return false;
        }

        $now = ($at ?? now())->format('H:i');
        $start = $this->quiet_hours_start;
        $end = $this->quiet_hours_end;

        if ($start < $end) {
            return $now >= $start && $now < $end;
        }

        return $now >= $start || $now < $end;
    }
}
