<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\PremiumTrialGrantedNotification;
use App\Services\ReferralService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ReferralPremiumTrialTest extends TestCase
{
    use RefreshDatabase;

    public function test_referral_milestones_grant_and_extend_premium_trials(): void
    {
        $this->freezeTime();
        config()->set('plans.referrals_per_premium_trial', 2);
        config()->set('plans.referral_premium_trial_days', 30);
        Notification::fake();

        $referrer = User::factory()->create();
        $referrals = User::factory()->count(4)->create(['referred_by_id' => $referrer->id]);
        $service = app(ReferralService::class);

        $service->qualify($referrals[0]);

        $this->assertNull($referrer->fresh()->premium_trial_ends_at);
        Notification::assertNothingSent();

        $service->qualify($referrals[1]);

        $this->assertSame(now()->addDays(30)->toIso8601String(), $referrer->fresh()->premium_trial_ends_at->toIso8601String());
        Notification::assertSentToTimes($referrer, PremiumTrialGrantedNotification::class, 1);

        $service->qualify($referrals[1]);
        $service->qualify($referrals[2]);

        $this->assertSame(now()->addDays(30)->toIso8601String(), $referrer->fresh()->premium_trial_ends_at->toIso8601String());
        Notification::assertSentToTimes($referrer, PremiumTrialGrantedNotification::class, 1);

        $service->qualify($referrals[3]);

        $this->assertSame(now()->addDays(60)->toIso8601String(), $referrer->fresh()->premium_trial_ends_at->toIso8601String());
        Notification::assertSentToTimes($referrer, PremiumTrialGrantedNotification::class, 2);
    }

    public function test_disabling_referral_trials_does_not_change_the_users_plan(): void
    {
        config()->set('plans.referrals_per_premium_trial', 0);
        Notification::fake();

        $referrer = User::factory()->create();
        $referred = User::factory()->create(['referred_by_id' => $referrer->id]);

        app(ReferralService::class)->qualify($referred);

        $this->assertFalse($referrer->fresh()->isPremium());
        $this->assertNull($referrer->fresh()->premium_trial_ends_at);
        Notification::assertNothingSent();
    }
}
