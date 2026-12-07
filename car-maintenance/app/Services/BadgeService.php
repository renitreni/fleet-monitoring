<?php

namespace App\Services;

use App\Enums\Badge;
use App\Models\Car;
use App\Models\OilChange;
use App\Models\TripParticipant;
use App\Models\User;

class BadgeService
{
    /**
     * Award any newly earned badges and return the catalog with earned state.
     *
     * @return array<int, array{key: string, label: string, description: string, earned: bool, awarded_at: ?string}>
     */
    public function sync(User $user): array
    {
        $earned = $user->userBadges()->pluck('awarded_at', 'badge');

        foreach (Badge::cases() as $badge) {
            if (! $earned->has($badge->value) && $this->qualifies($user, $badge)) {
                $user->userBadges()->firstOrCreate(['badge' => $badge->value], ['awarded_at' => now()]);
            }
        }

        $earned = $user->userBadges()->pluck('awarded_at', 'badge');

        return array_map(fn (Badge $badge): array => [
            'key' => $badge->value,
            'label' => $badge->label(),
            'description' => $badge->description(),
            'earned' => $earned->has($badge->value),
            'awarded_at' => $earned->get($badge->value)?->toIso8601String(),
        ], Badge::cases());
    }

    private function qualifies(User $user, Badge $badge): bool
    {
        return match ($badge) {
            Badge::FirstTrip => TripParticipant::where('user_id', $user->id)->exists(),
            Badge::RouteFinisher => TripParticipant::where('user_id', $user->id)
                ->whereNotNull('completed_at')
                ->whereHas('trip', fn ($query) => $query->where('is_route', true))
                ->exists(),
            Badge::OnTimeServicer => $this->servicedOnTime($user),
        };
    }

    /**
     * A user serviced on time when any car has an oil change logged on or
     * before the previous change's due date and due mileage.
     */
    private function servicedOnTime(User $user): bool
    {
        return $user->cars()->with('oilChanges')->get()
            ->contains(fn (Car $car): bool => $this->carServicedOnTime($car));
    }

    private function carServicedOnTime(Car $car): bool
    {
        $changes = $car->oilChanges->sortBy('last_changed_at')->values();

        foreach ($changes->skip(1)->values() as $index => $change) {
            /** @var OilChange $previous */
            $previous = $changes[$index];

            if ($change->last_changed_at->lte($previous->next_due_date)
                && $change->last_changed_mileage <= $previous->next_due_mileage) {
                return true;
            }
        }

        return false;
    }
}
