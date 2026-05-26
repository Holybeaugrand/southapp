<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OnboardingQuestion extends Model
{
    protected $fillable = [
        'question', 'category', 'difficulty', 'weight', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'weight'     => 'integer',
        'sort_order' => 'integer',
    ];

    public function answers(): HasMany
    {
        return $this->hasMany(OnboardingAnswer::class, 'question_id')->orderBy('sort_order');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function scopeForSession($query, int $count)
    {
        return $query->active()->inRandomOrder()->limit($count);
    }
}
