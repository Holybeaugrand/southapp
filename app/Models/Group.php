<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Group extends Model
{
    protected $fillable = [
        'group_category_id',
        'title',
        'slug',
        'short_description',
        'description',
        'location',
        'cover_image',
        'whatsapp',
        'contact_name',
        'members_count',
        'status',
        'views_count',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'members_count' => 'integer',
            'views_count' => 'integer',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Group $group) {
            if (! $group->slug) {
                $group->slug = Str::slug($group->title) . '-' . Str::random(5);
            }
        });
    }

    /* ---- Relationships ---- */

    public function category(): BelongsTo
    {
        return $this->belongsTo(GroupCategory::class, 'group_category_id');
    }

    /* ---- Scopes ---- */

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('status', 'active');
    }

    public function scopeSearch(Builder $q, ?string $keyword): Builder
    {
        if ($keyword) {
            return $q->where(function ($q2) use ($keyword) {
                $q2->where('title', 'like', "%{$keyword}%")
                   ->orWhere('description', 'like', "%{$keyword}%")
                   ->orWhere('short_description', 'like', "%{$keyword}%")
                   ->orWhere('location', 'like', "%{$keyword}%");
            });
        }
        return $q;
    }

    /* ---- Accessors ---- */

    public function getCoverUrlAttribute(): string
    {
        return $this->cover_image ? asset('storage/' . $this->cover_image) : '';
    }

    public function getWhatsappLinkAttribute(): ?string
    {
        $number = $this->whatsapp;
        if (! $number) return null;
        $number = preg_replace('/[^0-9]/', '', $number);
        if (str_starts_with($number, '0')) {
            $number = '27' . substr($number, 1);
        }
        $msg = urlencode("Hi, I'm interested in joining your group \"{$this->title}\".");
        return "https://wa.me/{$number}?text={$msg}";
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'active'    => 'sa-badge-success',
            'inactive'  => 'sa-badge-muted',
            default     => '',
        };
    }

    public function incrementViews(): void
    {
        $this->increment('views_count');
    }
}
