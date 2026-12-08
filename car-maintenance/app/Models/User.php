<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'normalized_name', 'email', 'email_verified_at', 'password', 'country', 'provider', 'provider_id', 'referred_by_id', 'premium_trial_ends_at', 'phone', 'sms_reminders'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory;
    use Notifiable;
    use SoftDeletes;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_active_at' => 'datetime',
            'is_analytics_admin' => 'boolean',
            'is_blog_admin' => 'boolean',
            'is_trip_admin' => 'boolean',
            'name_change_history' => 'array',
            'password' => 'hashed',
            'premium_trial_ends_at' => 'datetime',
            'sms_reminders' => 'boolean',
            'referral_qualified_at' => 'datetime',
        ];
    }

    /**
     * Get the cars owned by this user.
     */
    public function cars(): HasMany
    {
        return $this->hasMany(Car::class);
    }

    public function carCreations(): HasMany
    {
        return $this->hasMany(CarCreation::class);
    }

    public function blogPosts(): HasMany
    {
        return $this->hasMany(BlogPost::class, 'author_id');
    }

    public function userBadges(): HasMany
    {
        return $this->hasMany(UserBadge::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function referrer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'referred_by_id');
    }

    public function referrals(): HasMany
    {
        return $this->hasMany(User::class, 'referred_by_id');
    }

    public function isPremium(): bool
    {
        return $this->plan === 'premium' || $this->hasActivePremiumTrial();
    }

    /**
     * Whether a referral-earned premium trial is currently active.
     */
    public function hasActivePremiumTrial(): bool
    {
        return $this->premium_trial_ends_at !== null && $this->premium_trial_ends_at->isFuture();
    }

    /**
     * Check if the user authenticated via OAuth.
     */
    public function isOAuthUser(): bool
    {
        return ! is_null($this->provider);
    }
}
