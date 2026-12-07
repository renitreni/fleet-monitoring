<?php

namespace Database\Factories;

use App\Enums\MaintenanceType;
use App\Models\Car;
use App\Models\MaintenanceRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MaintenanceRecord>
 */
class MaintenanceRecordFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'car_id' => Car::factory(),
            'type' => fake()->randomElement(MaintenanceType::cases()),
            'performed_at' => now()->subMonths(2)->toDateString(),
            'mileage' => fake()->numberBetween(1000, 150000),
            'cost' => fake()->randomFloat(2, 20, 500),
        ];
    }
}
