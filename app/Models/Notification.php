<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'title',
        'body',
        'action_url',
        'meta',
        'is_read',
        'read_at',
        'archived_at',
        'delivered_at',
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
            'meta' => 'array',
            'read_at' => 'datetime',
            'archived_at' => 'datetime',
            'delivered_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeInbox(Builder $query): Builder
    {
        return $query->whereNull('archived_at');
    }

    public function scopeArchived(Builder $query): Builder
    {
        return $query->whereNotNull('archived_at');
    }

    public function scopeUnread(Builder $query): Builder
    {
        return $query->where('is_read', false);
    }

    public function getIsArchivedAttribute(): bool
    {
        return filled($this->archived_at);
    }

    public function getIconAttribute(): string
    {
        return $this->meta['icon']
            ?? match ($this->type) {
                'inquiry' => 'bi-chat-dots',
                'listing_approved' => 'bi-check2-circle',
                'listing_rejected' => 'bi-x-circle',
                'listing_expiring' => 'bi-clock-history',
                'marketing' => 'bi-megaphone',
                'system' => 'bi-shield-check',
                'favorite' => 'bi-heart',
                default => 'bi-bell',
            };
    }

    public function getToneAttribute(): string
    {
        return $this->meta['tone']
            ?? match ($this->type) {
                'inquiry' => 'red',
                'listing_approved' => 'success',
                'listing_rejected' => 'danger',
                'listing_expiring' => 'warning',
                'marketing' => 'muted',
                'system' => 'info',
                'favorite' => 'red',
                default => 'red',
            };
    }

    public function getStateLabelAttribute(): string
    {
        if ($this->is_archived) {
            return 'Archived';
        }

        return $this->is_read ? 'Read' : 'Unread';
    }

    public function getActionLabelAttribute(): string
    {
        return $this->meta['action_label'] ?? 'Open';
    }

    public function markRead(): void
    {
        $this->forceFill([
            'is_read' => true,
            'read_at' => $this->read_at ?? now(),
        ])->save();
    }

    public function archive(): void
    {
        $this->forceFill([
            'is_read' => true,
            'read_at' => $this->read_at ?? now(),
            'archived_at' => now(),
        ])->save();
    }

    public function restoreFromArchive(): void
    {
        $this->forceFill([
            'archived_at' => null,
        ])->save();
    }
}
