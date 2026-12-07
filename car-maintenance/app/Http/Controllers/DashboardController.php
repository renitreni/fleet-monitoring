<?php

namespace App\Http\Controllers;

use App\Services\ActivityStreak;
use App\Services\BadgeService;
use App\Services\OnboardingChecklist;
use App\Services\ReferralService;
use App\Services\TripStandings;
use Illuminate\Http\Request;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(
        Request $request,
        OnboardingChecklist $onboarding,
        BadgeService $badges,
        ActivityStreak $streak,
        TripStandings $standings,
        ReferralService $referrals,
    ): Response {
        $user = $request->user();

        $cars = $user->cars()
            ->with('oilChanges')
            ->latest()
            ->get();

        return inertia('Dashboard', [
            'stats' => [
                'total_cars' => $cars->count(),
                'overdue' => $cars->where('oil_status', 'overdue')->count(),
                'due_soon' => $cars->where('oil_status', 'due_soon')->count(),
            ],
            'cars' => $cars,
            'onboarding' => $onboarding->for($user),
            'gamification' => [
                'badges' => $badges->sync($user),
                'streak_months' => $streak->months($user),
            ],
            'leaderboards' => $standings->forUser($user),
            'referral' => $referrals->statsFor($user),
        ]);
    }
}
