<?php

namespace Database\Factories;

use App\Enums\DocumentCategory;
use App\Models\Car;
use App\Models\Document;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Document>
 */
class DocumentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $filename = fake()->word().'.pdf';

        return [
            'user_id' => User::factory(),
            'car_id' => Car::factory(),
            'title' => fake()->words(3, true),
            'category' => fake()->randomElement(DocumentCategory::cases())->value,
            'original_filename' => $filename,
            'path' => 'cars/'.Str::uuid()->toString().'/'.$filename,
            'mime_type' => 'application/pdf',
            'size_bytes' => fake()->numberBetween(10_000, 500_000),
            'expires_at' => null,
            'notes' => null,
        ];
    }

    /**
     * Indicate that the document belongs to the given car and its owner.
     */
    public function forCar(Car $car): static
    {
        return $this->state(fn (array $attributes) => [
            'car_id' => $car->id,
            'user_id' => $car->user_id,
        ]);
    }
}
