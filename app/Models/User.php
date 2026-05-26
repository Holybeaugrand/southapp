<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'phone', 'whatsapp_number', 'avatar',
        'role', 'is_active', 'email_verified_at', 'phone_verified_at', 'onboarding_verified_at',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at'        => 'datetime',
            'phone_verified_at'        => 'datetime',
            'onboarding_verified_at'   => 'datetime',
            'password'                 => 'hashed',
            'is_active'                => 'boolean',
        ];
    }

    public function needsOnboarding(): bool
    {
        return is_null($this->onboarding_verified_at);
    }

    public function onboardingSession(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(OnboardingSession::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function sellerProfile(): HasOne
    {
        return $this->hasOne(SellerProfile::class);
    }

    public function listings(): HasMany
    {
        return $this->hasMany(Listing::class);
    }

    public function businesses(): HasMany
    {
        return $this->hasMany(Business::class);
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }

    public function favoritedListings()
    {
        return $this->belongsToMany(Listing::class, 'favorites')->withTimestamps();
    }

    public function inquiriesSent(): HasMany
    {
        return $this->hasMany(Inquiry::class, 'sender_id');
    }

    public function inquiriesReceived(): HasMany
    {
        return $this->hasMany(Inquiry::class, 'receiver_id');
    }

    public function otpChallenges(): HasMany
    {
        return $this->hasMany(OtpChallenge::class);
    }

    public function pin(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(UserPin::class);
    }

    public function webAuthnCredentials(): HasMany
    {
        return $this->hasMany(WebAuthnCredential::class);
    }

    public function hasPinEnabled(): bool
    {
        return $this->pin?->is_enabled ?? false;
    }

    public function hasWebAuthn(): bool
    {
        return $this->webAuthnCredentials()->active()->exists();
    }

    public function appNotifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function notificationPreferences(): HasOne
    {
        return $this->hasOne(NotificationPreference::class);
    }

    public function pushSubscriptions(): HasMany
    {
        return $this->hasMany(PushSubscription::class);
    }

    public function savedSearches(): HasMany
    {
        return $this->hasMany(SavedSearch::class);
    }

    public function badges(): BelongsToMany
    {
        return $this->belongsToMany(BadgeType::class, 'user_badges')
            ->withPivot('status', 'admin_note', 'request_note', 'revoke_reason', 'granted_by', 'granted_at', 'revoked_at', 'expires_at', 'requested_at')
            ->withTimestamps();
    }

    public function activeBadges(): BelongsToMany
    {
        return $this->badges()
            ->wherePivot('status', 'active')
            ->where('badge_types.is_active', true)
            ->where('badge_types.is_public', true)
            ->where(function ($q) {
                $q->whereNull('user_badges.expires_at')
                  ->orWhere('user_badges.expires_at', '>', now());
            })
            ->orderByDesc('badge_types.priority');
    }

    public function getVisibleBadgesAttribute()
    {
        if (! $this->relationLoaded('activeBadges')) {
            $this->load('activeBadges');
        }
        return $this->activeBadges;
    }

    public function hasBadge(string $slug): bool
    {
        return $this->activeBadges()->where('slug', $slug)->exists();
    }

    public function primaryBadge(): ?BadgeType
    {
        return $this->activeBadges()->first();
    }

    public function getAvatarUrlAttribute(): string
    {
        return $this->avatar
            ? asset('storage/' . $this->avatar)
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=A62C2C&color=fff&size=128';
    }
}
