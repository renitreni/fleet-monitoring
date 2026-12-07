<?php

namespace App\Services;

use App\Models\Car;
use App\Models\CarCreation;
use App\Models\User;

class CarCreationQuota
{
    public function limit(User $user): ?int
    {
        if ($user->isPremium()) {
            return null;
        }

        return config('plans.free_weekly_car_limit') + $this->referralBonus($user);
    }

    /**
     * Extra weekly car slots earned through qualified referrals.
     */
    public function referralBonus(User $user): int
    {
        return $user->referrals()->whereNotNull('referral_qualified_at')->count()
            * (int) config('plans.referral_bonus_car_slots');
    }

    public function used(User $user): int
    {
        return CarCreation::whereBelongsTo($user)
            ->where('created_at', '>=', now()->startOfWeek())
            ->count();
    }

    public function remaining(User $user): ?int
    {
        $limit = $this->limit($user);

        return $limit === null ? null : max(0, $limit - $this->used($user));
    }

    public function canCreate(User $user): bool
    {
        $remaining = $this->remaining($user);

        return $remaining === null || $remaining > 0;
    }

    public function record(User $user, Car $car): void
    {
        CarCreation::create([
            'user_id' => $user->id,
            'car_id' => $car->id,
        ]);
    }
}
