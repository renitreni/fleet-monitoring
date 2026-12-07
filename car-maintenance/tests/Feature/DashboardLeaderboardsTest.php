<?php

namespace Tests\Feature;

use App\Models\Trip;
use App\Models\TripParticipant;
use App\Models\User;
use App\Services\TripStandings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardLeaderboardsTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_open_joined_trips_appear_on_the_leaderboard(): void
    {
        $user = User::factory()->create();

        $open = Trip::factory()->create(['name' => 'Open trip']);
        TripParticipant::factory()->create(['user_id' => $user->id, 'trip_id' => $open]);

        $ended = Trip::factory()->create(['ends_at' => now()->subDay()]);
        TripParticipant::factory()->create(['user_id' => $user->id, 'trip_id' => $ended]);

        $left = Trip::factory()->create();
        TripParticipant::factory()->create(['user_id' => $user->id, 'trip_id' => $left, 'left_at' => now()]);

        $boards = app(TripStandings::class)->forUser($user);

        $this->assertCount(1, $boards);
        $this->assertSame('Open trip', $boards[0]['name']);
        $this->assertSame(route('trips.show', $open), $boards[0]['url']);
        $this->assertSame($user->id, $boards[0]['standings'][0]['user_id']);
    }

    public function test_leaderboards_are_limited_to_three_trips(): void
    {
        $user = User::factory()->create();

        Trip::factory()->count(5)->create()
            ->each(fn (Trip $trip) => TripParticipant::factory()->create(['user_id' => $user->id, 'trip_id' => $trip]));

        $this->assertCount(3, app(TripStandings::class)->forUser($user));
    }

    public function test_standings_rank_participants_by_progress(): void
    {
        $user = User::factory()->create();
        $trip = Trip::factory()->create();

        TripParticipant::factory()->create(['trip_id' => $trip, 'progress_m' => 100]);
        TripParticipant::factory()->create(['trip_id' => $trip, 'user_id' => $user->id, 'progress_m' => 400]);
        TripParticipant::factory()->create(['trip_id' => $trip, 'progress_m' => 250]);

        $boards = app(TripStandings::class)->forUser($user);

        $this->assertSame([1, 2, 3], array_column($boards[0]['standings'], 'rank'));
        $this->assertSame($user->id, $boards[0]['standings'][0]['user_id']);
    }
}
