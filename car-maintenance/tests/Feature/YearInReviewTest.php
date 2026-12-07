<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\FuelLog;
use App\Models\MaintenanceRecord;
use App\Models\OilChange;
use App\Models\TripParticipant;
use App\Models\User;
use App\Models\UserBadge;
use App\Services\YearInReview;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class YearInReviewTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2026-12-07 10:00:00');
    }

    private function userWithHistory(): User
    {
        $user = User::factory()->create();
        $car = Car::factory()->for($user)->create();

        FuelLog::factory()->for($car)->create(['filled_at' => '2026-03-10', 'mileage' => 10000, 'cost' => 60]);
        FuelLog::factory()->for($car)->create(['filled_at' => '2026-06-15', 'mileage' => 10500, 'cost' => 40]);
        FuelLog::factory()->for($car)->create(['filled_at' => '2025-11-01', 'mileage' => 9000, 'cost' => 999]);
        MaintenanceRecord::factory()->for($car)->create(['performed_at' => '2026-04-01', 'mileage' => 10200, 'cost' => 50]);
        OilChange::factory()->for($car)->create(['last_changed_at' => '2026-04-01']);

        TripParticipant::factory()->create(['user_id' => $user->id, 'completed_at' => '2026-05-01 12:00:00']);
        TripParticipant::factory()->create(['user_id' => $user->id, 'completed_at' => null]);
        UserBadge::factory()->create(['user_id' => $user->id, 'badge' => 'first_trip', 'awarded_at' => '2026-05-01']);

        return $user;
    }

    public function test_the_review_aggregates_only_the_requested_year(): void
    {
        $review = app(YearInReview::class)->for($this->userWithHistory(), 2026);

        $this->assertSame(2026, $review['year']);
        $this->assertSame(1, $review['cars']);
        $this->assertSame(500, $review['distance_km']);
        $this->assertSame(100.0, $review['fuel_total']);
        $this->assertSame(50.0, $review['maintenance_total']);
        $this->assertSame(150.0, $review['total_spent']);
        $this->assertSame(1, $review['oil_changes']);
        $this->assertSame(1, $review['maintenance_records']);
        $this->assertSame(2, $review['fuel_logs']);
        $this->assertSame(2, $review['trips_joined']);
        $this->assertSame(1, $review['trips_completed']);
        $this->assertSame(1, $review['badges_earned']);
    }

    public function test_the_owner_can_view_the_review_page(): void
    {
        $user = $this->userWithHistory();

        $this->actingAs($user)
            ->get('/year-in-review')
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->component('YearInReview/Show', false)
                    ->where('review.year', 2026)
                    ->where('review.total_spent', 150)
                    ->where('isOwner', true)
                    ->where('shareUrl', null)
            );
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/year-in-review')->assertRedirect(route('login'));
    }

    public function test_sharing_creates_a_public_link_and_revoking_disables_it(): void
    {
        $user = $this->userWithHistory();

        $this->actingAs($user)->post('/year-in-review/share')->assertRedirect();

        $token = $user->fresh()->year_review_share_token;
        $this->assertNotNull($token);

        $this->get(route('year-review.public', $token))
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->component('YearInReview/Show', false)
                    ->where('isOwner', false)
                    ->where('review.name', $user->name)
                    ->where('review.total_spent', 150)
            );

        $this->actingAs($user)->delete('/year-in-review/share')->assertRedirect();
        $this->assertNull($user->fresh()->year_review_share_token);

        $this->get(route('year-review.public', $token))->assertNotFound();
    }

    public function test_sharing_twice_keeps_the_same_link(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/year-in-review/share');
        $token = $user->fresh()->year_review_share_token;

        $this->actingAs($user)->post('/year-in-review/share');
        $this->assertSame($token, $user->fresh()->year_review_share_token);
    }

    public function test_unknown_share_tokens_are_not_found(): void
    {
        $this->get('/review/'.fake()->uuid())->assertNotFound();
    }
}
