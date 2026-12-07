<?php

namespace Database\Factories;

use App\Models\Car;
use App\Models\FuelLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FuelLog>
 */
class FuelLogFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'car_id' => Car::factory(),
            'filled_at' => now()->subDays(fake()->numberBetween(1, 60))->toDateString(),
            'mileage' => fake()->numberBetween(1000, 150000),
            'liters' => fake()->randomFloat(2, 20, 60),
            'cost' => fake()->randomFloat(2, 20, 120),
        ];
    }
}
