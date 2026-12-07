<?php

namespace App\Services;

use App\Models\Car;
use App\Models\NotificationLog;
use App\Models\User;
use App\Notifications\EngagementNotification;

class LifecycleEmails
{
    public function __construct(protected NotificationService $notificationService) {}

    /**
     * Email the user and log it, unless the same message was already sent
     * (for the same car, when given) within the cooldown. A null cooldown means "once, ever".
     */
    public function send(User $user, string $type, ?Car $car = null, ?int $cooldownDays = null): bool
    {
        if ($this->alreadySent($user, $type, $car, $cooldownDays)) {
            return false;
        }

        $notification = new EngagementNotification($type, $car);

        $user->notify($notification);

        $this->notificationService->send($user, $type, array_filter([
            'message' => $notification->message(),
            'car_id' => $car?->id,
            'car_make' => $car?->make,
            'car_model' => $car?->model,
        ]));

        return true;
    }

    private function alreadySent(User $user, string $type, ?Car $car, ?int $cooldownDays): bool
    {
        return NotificationLog::where('notifiable_id', $user->id)
            ->where('notifiable_type', User::class)
            ->where('notification_type', $type)
            ->when($car, fn ($query) => $query->where('data->car_id', $car->id))
            ->when($cooldownDays !== null, fn ($query) => $query->where('sent_at', '>=', now()->subDays($cooldownDays)))
            ->exists();
    }
}
