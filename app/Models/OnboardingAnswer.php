<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OnboardingAnswer extends Model
{
    protected $fillable = ['question_id', 'text', 'is_correct', 'sort_order'];

    protected $casts = [
        'is_correct'  => 'boolean',
        'sort_order'  => 'integer',
    ];

    public function question(): BelongsTo
    {
        return $this->belongsTo(OnboardingQuestion::class, 'question_id');
    }
}
