<?php

namespace App\Services;

use App\Models\Car;
use App\Models\TripParticipant;
use App\Models\User;

class OnboardingChecklist
{
    /**
     * @return array{steps: array<int, array{key: string, label: string, done: bool, href: string}>, completed: int, total: int, percent: int, is_complete: bool}
     */
    public function for(User $user): array
    {
        $cars = $user->cars()->withCount('oilChanges')->get();

        $carWithoutOilChange = $cars->first(fn (Car $car): bool => $car->oil_changes_count === 0);
        $carWithoutMileage = $cars->first(fn (Car $car): bool => $car->mileage_updated_at === null);

        $steps = [
            [
                'key' => 'add_car',
                'label' => 'Add your car',
                'done' => $cars->isNotEmpty(),
                'href' => route('cars.create'),
            ],
            [
                'key' => 'log_oil_change',
                'label' => 'Log your last oil change',
                'done' => $cars->isNotEmpty() && $carWithoutOilChange === null,
                'href' => $this->carHref($cars->first(), $carWithoutOilChange),
            ],
            [
                'key' => 'set_mileage',
                'label' => 'Update your current mileage',
                'done' => $cars->isNotEmpty() && $carWithoutMileage === null,
                'href' => $this->carHref($cars->first(), $carWithoutMileage),
            ],
            [
                'key' => 'join_route',
                'label' => 'Join a road-trip route',
                'done' => TripParticipant::where('user_id', $user->id)->exists(),
                'href' => route('trips.index'),
            ],
        ];

        $completed = count(array_filter($steps, fn (array $step): bool => $step['done']));
        $total = count($steps);

        return [
            'steps' => $steps,
            'completed' => $completed,
            'total' => $total,
            'percent' => (int) round($completed / $total * 100),
            'is_complete' => $completed === $total,
        ];
    }

    private function carHref(?Car $firstCar, ?Car $targetCar): string
    {
        $car = $targetCar ?? $firstCar;

        return $car ? route('cars.show', $car) : route('cars.create');
    }
}
