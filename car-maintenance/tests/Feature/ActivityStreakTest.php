<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\FuelLog;
use App\Models\MaintenanceRecord;
use App\Models\OilChange;
use App\Models\User;
use App\Services\ActivityStreak;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivityStreakTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2026-12-07 10:00:00');
    }

    private function streak(User $user): int
    {
        return app(ActivityStreak::class)->months($user);
    }

    public function test_a_user_without_activity_has_no_streak(): void
    {
        $this->assertSame(0, $this->streak(User::factory()->create()));
    }

    public function test_activity_in_the_current_month_starts_a_streak(): void
    {
        $car = Car::factory()->for(User::factory()->create())->create();
        FuelLog::factory()->for($car)->create(['filled_at' => '2026-12-01']);

        $this->assertSame(1, $this->streak($car->user));
    }

    public function test_an_idle_current_month_does_not_break_the_streak(): void
    {
        $car = Car::factory()->for(User::factory()->create())->create();
        OilChange::factory()->for($car)->create(['last_changed_at' => '2026-10-15']);
        MaintenanceRecord::factory()->for($car)->create(['performed_at' => '2026-11-03']);

        $this->assertSame(2, $this->streak($car->user));
    }

    public function test_a_gap_between_months_resets_the_streak(): void
    {
        $car = Car::factory()->for(User::factory()->create())->create();
        FuelLog::factory()->for($car)->create(['filled_at' => '2026-12-02']);
        FuelLog::factory()->for($car)->create(['filled_at' => '2026-10-20']);

        $this->assertSame(1, $this->streak($car->user));
    }

    public function test_only_old_activity_earns_no_streak(): void
    {
        $car = Car::factory()->for(User::factory()->create())->create();
        FuelLog::factory()->for($car)->create(['filled_at' => '2026-08-15']);

        $this->assertSame(0, $this->streak($car->user));
    }

    public function test_other_users_activity_does_not_count(): void
    {
        $car = Car::factory()->for(User::factory()->create())->create();
        FuelLog::factory()->for($car)->create(['filled_at' => '2026-12-01']);

        $this->assertSame(0, $this->streak(User::factory()->create()));
    }
}
