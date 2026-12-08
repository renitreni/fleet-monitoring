<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\PremiumTrialGrantedNotification;
use Illuminate\Support\Str;

class ReferralService
{
    /**
     * Get the user's referral code, generating and persisting one on first use.
     */
    public function codeFor(User $user): string
    {
        if ($user->referral_code === null) {
            do {
                $code = Str::lower(Str::random(8));
            } while (User::where('referral_code', $code)->exists());

            $user->forceFill(['referral_code' => $code])->save();
        }

        return $user->referral_code;
    }

    /**
     * Find the referrer for a registration code, ignoring unknown codes and
     * self-referrals.
     */
    public function referrerFor(?string $code, ?string $email = null): ?User
    {
        if (! $code) {
            return null;
        }

        $referrer = User::where('referral_code', $code)->first();

        if ($referrer === null || ($email !== null && $referrer->email === $email)) {
            return null;
        }

        return $referrer;
    }

    /**
     * Mark the user's referral as qualified (first car added) so the
     * referrer earns a bonus car slot. Runs once per referred user.
     * Every configured number of qualified referrals also earns the
     * referrer a premium trial.
     */
    public function qualify(User $user): void
    {
        if ($user->referred_by_id !== null && $user->referral_qualified_at === null) {
            $user->forceFill(['referral_qualified_at' => now()])->save();

            $referrer = $user->referrer;

            if ($referrer !== null) {
                $this->grantPremiumTrialForMilestone($referrer);
            }
        }
    }

    /**
     * Extend the referrer's premium trial every time their qualified
     * referral count reaches a multiple of the configured threshold.
     */
    private function grantPremiumTrialForMilestone(User $referrer): void
    {
        $threshold = (int) config('plans.referrals_per_premium_trial');

        if ($threshold < 1) {
            return;
        }

        $qualified = $this->qualifiedCount($referrer);

        if ($qualified % $threshold !== 0) {
            return;
        }

        $days = (int) config('plans.referral_premium_trial_days');
        $base = $referrer->hasActivePremiumTrial() ? $referrer->premium_trial_ends_at : now();

        $referrer->forceFill(['premium_trial_ends_at' => $base->copy()->addDays($days)])->save();

        $referrer->notify(new PremiumTrialGrantedNotification($days, $referrer->premium_trial_ends_at));
    }

    /**
     * Number of qualified referrals, each granting bonus car slots.
     */
    public function qualifiedCount(User $user): int
    {
        return $user->referrals()->whereNotNull('referral_qualified_at')->count();
    }

    /**
     * @return array{url: string, referred_count: int, qualified_count: int, bonus_slots: int}
     */
    public function statsFor(User $user): array
    {
        $qualified = $this->qualifiedCount($user);

        return [
            'url' => route('register', ['ref' => $this->codeFor($user)]),
            'referred_count' => $user->referrals()->count(),
            'qualified_count' => $qualified,
            'bonus_slots' => $qualified * (int) config('plans.referral_bonus_car_slots'),
        ];
    }
}
