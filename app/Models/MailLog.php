<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MailLog extends Model
{
    protected $fillable = [
        'to_address', 'to_name', 'from_address', 'from_name',
        'subject', 'mailer', 'status', 'error', 'attempts',
        'headers', 'meta', 'size_bytes', 'sent_at',
    ];

    protected $casts = [
        'headers'    => 'array',
        'meta'       => 'array',
        'attempts'   => 'integer',
        'size_bytes' => 'integer',
        'sent_at'    => 'datetime',
    ];

    public const STATUS_QUEUED = 'queued';
    public const STATUS_SENT   = 'sent';
    public const STATUS_FAILED = 'failed';

    public function scopeSent($q)   { return $q->where('status', self::STATUS_SENT); }
    public function scopeFailed($q) { return $q->where('status', self::STATUS_FAILED); }
    public function scopeToday($q)  { return $q->whereDate('created_at', today()); }

    public static function stats(): array
    {
        $today  = static::query()->whereDate('created_at', today())->count();
        $sent   = static::query()->sent()->today()->count();
        $failed = static::query()->failed()->today()->count();
        $total  = static::query()->count();
        $lastFailed = static::query()->failed()->latest()->first();
        $lastSent   = static::query()->sent()->latest()->first();

        return [
            'today_total'    => $today,
            'today_sent'     => $sent,
            'today_failed'   => $failed,
            'all_time_total' => $total,
            'success_rate'   => $today > 0 ? round(($sent / $today) * 100) : null,
            'last_sent_at'   => $lastSent?->sent_at ?? $lastSent?->created_at,
            'last_failed_at' => $lastFailed?->created_at,
            'last_error'     => $lastFailed?->error,
        ];
    }
}
