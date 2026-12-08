<?php

namespace App\Http\Controllers;

use App\Services\PlanFeatures;
use App\Services\ReferralService;
use Illuminate\Http\Request;
use Inertia\Response;

class PremiumController extends Controller
{
    /**
     * Show the premium bundle, the user's current plan state, and how to earn
     * premium through referrals.
     */
    public function show(Request $request, PlanFeatures $planFeatures, ReferralService $referrals): Response
    {
        $user = $request->user();
        $qualified = $referrals->qualifiedCount($user);
        $threshold = max(1, (int) config('plans.referrals_per_premium_trial'));

        return inertia('Premium/Show', [
            'isPremium' => $user->isPremium(),
            'trialEndsAt' => $user->premium_trial_ends_at?->toIso8601String(),
            'features' => $planFeatures->forUser($user),
            'referral' => [
                ...$referrals->statsFor($user),
                'trial_threshold' => $threshold,
                'trial_days' => (int) config('plans.referral_premium_trial_days'),
                'progress' => $qualified % $threshold,
            ],
        ]);
    }
}
