<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OnboardingSession extends Model
{
    protected $fillable = [
        'user_id', 'question_ids', 'answers', 'score', 'max_score',
        'status', 'attempt_number', 'ip_address', 'completed_at',
    ];

    protected $casts = [
        'question_ids' => 'array',
        'answers'      => 'array',
        'score'        => 'integer',
        'max_score'    => 'integer',
        'attempt_number' => 'integer',
        'completed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isPending(): bool  { return $this->status === 'pending'; }
    public function isPassed(): bool   { return $this->status === 'passed'; }
    public function isFailed(): bool   { return $this->status === 'failed'; }

    public static function latestPendingForUser(User $user): ?self
    {
        return static::where('user_id', $user->id)
            ->where('status', 'pending')
            ->latest()
            ->first();
    }

    public static function countAttemptsForUser(User $user): int
    {
        return static::where('user_id', $user->id)->count();
    }
}
