<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Announcement extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'content',
        'type',
        'icon',
        'color',
        'image',
        'action_text',
        'action_url',
        'is_active',
        'is_pinned',
        'published_at',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_pinned' => 'boolean',
            'published_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            });
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where(function ($q) {
            $q->whereNull('published_at')
                ->orWhere('published_at', '<=', now());
        });
    }

    public function scopeNotExpired(Builder $query): Builder
    {
        return $query->where(function ($q) {
            $q->whereNull('expires_at')
                ->orWhere('expires_at', '>', now());
        });
    }

    public function scopePinned(Builder $query): Builder
    {
        return $query->where('is_pinned', true);
    }

    public function scopeByType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    public function isPublished(): bool
    {
        return $this->published_at === null || $this->published_at->isPast();
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    public function isVisible(): bool
    {
        return $this->is_active && $this->isPublished() && !$this->isExpired();
    }

    public function typeLabel(): string
    {
        return match($this->type) {
            'update' => 'Update',
            'alert' => 'Alert',
            'promotion' => 'Promotion',
            'event' => 'Event',
            default => 'News',
        };
    }

    public function typeIcon(): string
    {
        return $this->icon ?: match($this->type) {
            'update' => 'bi-arrow-up-circle',
            'alert' => 'bi-exclamation-triangle',
            'promotion' => 'bi-tag',
            'event' => 'bi-calendar-event',
            default => 'bi-info-circle',
        };
    }

    public function colorClass(): string
    {
        return match($this->color) {
            'success' => 'success',
            'warning' => 'warning',
            'danger' => 'danger',
            'info' => 'info',
            default => 'primary',
        };
    }
}
