<?php

namespace App\Console\Commands;

use App\Models\Car;
use App\Models\User;
use App\Notifications\EngagementNotification;
use App\Services\LifecycleEmails;
use Illuminate\Console\Command;

class SendEngagementEmails extends Command
{
    protected $signature = 'engagement:send';

    protected $description = 'Send onboarding, inactivity, mileage and missing oil change reminders.';

    public function handle(LifecycleEmails $emails): int
    {
        $sent = $this->sendSetupReminders($emails)
            + $this->sendInactivityNudges($emails)
            + $this->sendMileageNudges($emails)
            + $this->sendNoOilChangeReminders($emails);

        $this->info("{$sent} engagement email(s) sent.");

        return self::SUCCESS;
    }

    /**
     * Users who signed up 2-7 days ago and still have a car without a logged oil change (or no car).
     */
    private function sendSetupReminders(LifecycleEmails $emails): int
    {
        $users = User::whereBetween('created_at', [now()->subDays(7), now()->subDays(2)])
            ->where(function ($query) {
                $query->whereDoesntHave('cars')
                    ->orWhereHas('cars', fn ($cars) => $cars->whereDoesntHave('oilChanges'));
            })
            ->get();

        return $users->filter(fn (User $user): bool => $emails->send($user, EngagementNotification::SETUP_REMINDER))->count();
    }

    private function sendInactivityNudges(LifecycleEmails $emails): int
    {
        $users = User::where('last_active_at', '<=', now()->subDays(30))->get();

        return $users->filter(fn (User $user): bool => $emails->send($user, EngagementNotification::INACTIVITY_NUDGE, cooldownDays: 90))->count();
    }

    private function sendMileageNudges(LifecycleEmails $emails): int
    {
        $cars = Car::with('user')
            ->whereRaw('COALESCE(mileage_updated_at, created_at) <= ?', [now()->subDays(30)])
            ->get();

        return $cars->filter(fn (Car $car): bool => $emails->send($car->user, EngagementNotification::MILEAGE_UPDATE_NUDGE, $car, cooldownDays: 30))->count();
    }

    /**
     * Cars skipped by oil-changes:check because no oil change has ever been logged.
     */
    private function sendNoOilChangeReminders(LifecycleEmails $emails): int
    {
        $cars = Car::with('user')
            ->whereDoesntHave('oilChanges')
            ->where('created_at', '<=', now()->subDays(7))
            ->get();

        return $cars->filter(fn (Car $car): bool => $emails->send($car->user, EngagementNotification::NO_OIL_CHANGE_REMINDER, $car, cooldownDays: 30))->count();
    }
}
