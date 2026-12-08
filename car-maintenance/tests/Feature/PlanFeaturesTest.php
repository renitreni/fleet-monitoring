<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\PlanFeatures;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PlanFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_free_users_have_all_premium_features_locked(): void
    {
        $features = app(PlanFeatures::class)->forUser(User::factory()->create());

        $this->assertSame(
            ['unlimited_cars', 'cost_analytics', 'document_storage', 'sms_reminders', 'ai_suggestions'],
            array_column($features, 'key')
        );
        $this->assertSame([false, false, false, false, false], array_column($features, 'unlocked'));
    }

    public function test_premium_users_have_every_bundle_feature_unlocked(): void
    {
        $features = app(PlanFeatures::class)->forUser(User::factory()->premium()->create());

        $this->assertSame([true, true, true, true, true], array_column($features, 'unlocked'));
    }

    public function test_only_an_active_referral_trial_unlocks_premium_features(): void
    {
        $activeTrial = User::factory()->create(['premium_trial_ends_at' => now()->addDay()]);
        $expiredTrial = User::factory()->create(['premium_trial_ends_at' => now()->subSecond()]);

        $this->assertTrue($activeTrial->isPremium());
        $this->assertFalse($expiredTrial->isPremium());
    }

    public function test_premium_page_renders_features_and_referral_progress(): void
    {
        $user = User::factory()->create(['referral_code' => 'invite123']);
        User::factory()->create([
            'referred_by_id' => $user->id,
            'referral_qualified_at' => now(),
        ]);

        $this->actingAs($user)
            ->get(route('premium.show'))
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->component('Premium/Show')
                    ->where('isPremium', false)
                    ->has('features', 5)
                    ->where('referral.qualified_count', 1)
                    ->where('referral.progress', 1)
                    ->where('referral.trial_threshold', 3)
                    ->where('referral.trial_days', 30)
            );
    }

    public function test_premium_page_requires_authentication(): void
    {
        $this->get(route('premium.show'))->assertRedirect(route('login'));
    }
}
