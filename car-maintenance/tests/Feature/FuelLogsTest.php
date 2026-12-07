<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\FuelLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FuelLogsTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_log_and_delete_fuel(): void
    {
        $user = User::factory()->create();
        $car = Car::factory()->for($user)->create();

        $this->actingAs($user)->post(route('cars.fuel-logs.store', $car), [
            'filled_at' => now()->toDateString(),
            'mileage' => 12000,
            'liters' => 40.5,
            'cost' => 60,
        ])->assertRedirect(route('cars.show', $car));

        $log = $car->fuelLogs()->firstOrFail();
        $this->assertSame('40.50', $log->liters);

        $this->actingAs($user)->delete(route('cars.fuel-logs.destroy', [$car, $log]))->assertRedirect();
        $this->assertModelMissing($log);
    }

    public function test_validation_rejects_bad_input_and_other_users(): void
    {
        $user = User::factory()->create();
        $car = Car::factory()->for($user)->create();

        $this->actingAs($user)->post(route('cars.fuel-logs.store', $car), ['liters' => 0, 'cost' => -1])
            ->assertSessionHasErrors(['filled_at', 'mileage', 'liters', 'cost']);

        $this->actingAs(User::factory()->create())->post(route('cars.fuel-logs.store', $car), [
            'filled_at' => now()->toDateString(), 'mileage' => 1, 'liters' => 1, 'cost' => 1,
        ])->assertForbidden();
    }

    public function test_cannot_delete_a_log_through_another_car(): void
    {
        $user = User::factory()->create();
        $car = Car::factory()->for($user)->create();
        $log = FuelLog::factory()->for(Car::factory()->for($user))->create();

        $this->actingAs($user)->delete(route('cars.fuel-logs.destroy', [$car, $log]))->assertNotFound();
    }
}
