<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\OilChange;
use App\Models\Trip;
use App\Models\TripParticipant;
use App\Models\User;
use App\Services\BadgeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class BadgesTest extends TestCase
{
    use RefreshDatabase;

    private function badgeState(User $user, string $key): ?array
    {
        return collect(app(BadgeService::class)->sync($user))->firstWhere('key', $key);
    }

    public function test_no_badges_are_earned_for_a_new_user(): void
    {
        $user = User::factory()->create();

        $badges = app(BadgeService::class)->sync($user);

        $this->assertCount(3, $badges);
        $this->assertFalse(collect($badges)->contains('earned', true));
        $this->assertDatabaseCount('user_badges', 0);
    }

    public function test_first_trip_badge_is_awarded_after_joining_a_trip(): void
    {
        $user = User::factory()->create();
        TripParticipant::factory()->create(['user_id' => $user->id]);

        $this->assertTrue($this->badgeState($user, 'first_trip')['earned']);
    }

    public function test_route_finisher_requires_a_completed_route(): void
    {
        $user = User::factory()->create();
        TripParticipant::factory()->create([
            'user_id' => $user->id,
            'completed_at' => now(),
        ]);

        $this->assertFalse($this->badgeState($user, 'route_finisher')['earned']);

        TripParticipant::factory()->create([
            'user_id' => $user->id,
            'trip_id' => Trip::factory()->create(['is_route' => true]),
            'completed_at' => now(),
        ]);

        $this->assertTrue($this->badgeState($user, 'route_finisher')['earned']);
    }

    public function test_on_time_servicer_is_awarded_for_an_early_oil_change(): void
    {
        $user = User::factory()->create();
        $car = Car::factory()->for($user)->create();

        OilChange::factory()->for($car)->create([
            'last_changed_at' => '2026-01-10',
            'last_changed_mileage' => 10000,
            'next_due_date' => '2026-07-10',
            'next_due_mileage' => 15000,
        ]);
        OilChange::factory()->for($car)->create([
            'last_changed_at' => '2026-06-20',
            'last_changed_mileage' => 14800,
            'next_due_date' => '2026-12-20',
            'next_due_mileage' => 19800,
        ]);

        $this->assertTrue($this->badgeState($user, 'on_time_servicer')['earned']);
    }

    public function test_on_time_servicer_is_not_awarded_for_a_late_oil_change(): void
    {
        $user = User::factory()->create();
        $car = Car::factory()->for($user)->create();

        OilChange::factory()->for($car)->create([
            'last_changed_at' => '2026-01-10',
            'last_changed_mileage' => 10000,
            'next_due_date' => '2026-07-10',
            'next_due_mileage' => 15000,
        ]);
        OilChange::factory()->for($car)->create([
            'last_changed_at' => '2026-08-01',
            'last_changed_mileage' => 15600,
            'next_due_date' => '2027-02-01',
            'next_due_mileage' => 20600,
        ]);

        $this->assertFalse($this->badgeState($user, 'on_time_servicer')['earned']);
    }

    public function test_badges_keep_their_original_award_time(): void
    {
        $this->freezeTime();

        $user = User::factory()->create();
        TripParticipant::factory()->create(['user_id' => $user->id]);

        $first = $this->badgeState($user, 'first_trip');
        $this->travel(3)->days();
        $second = $this->badgeState($user, 'first_trip');

        $this->assertSame($first['awarded_at'], $second['awarded_at']);
        $this->assertSame(1, $user->userBadges()->where('badge', 'first_trip')->count());
    }

    public function test_dashboard_includes_gamification_leaderboards_and_referral_props(): void
    {
        $user = User::factory()->create();
        TripParticipant::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->component('Dashboard', false)
                    ->has('gamification.badges', 3)
                    ->where('gamification.streak_months', 0)
                    ->has('leaderboards', 1)
                    ->where('leaderboards.0.standings.0.user_id', $user->id)
                    ->where('referral.referred_count', 0)
            );

        $this->assertDatabaseHas('user_badges', ['user_id' => $user->id, 'badge' => 'first_trip']);
    }
}
