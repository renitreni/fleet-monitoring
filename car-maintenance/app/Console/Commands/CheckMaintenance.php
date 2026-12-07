<?php

namespace App\Console\Commands;

use App\Models\Car;
use App\Models\NotificationLog;
use App\Notifications\MaintenanceDueNotification;
use App\Services\MaintenanceStatuses;
use Illuminate\Console\Command;

class CheckMaintenance extends Command
{
    protected $signature = 'maintenance:check';

    protected $description = 'Notify owners of overdue or due-soon maintenance items (tires, brakes, battery, registration, insurance, inspection, filters).';

    public function handle(MaintenanceStatuses $statuses): int
    {
        $sent = 0;

        Car::with('user')->whereHas('maintenanceRecords')->each(function (Car $car) use ($statuses, &$sent): void {
            foreach ($statuses->for($car) as $key => $entry) {
                if ($entry['status'] === 'ok') {
                    continue;
                }

                $type = "maintenance_{$key}_{$entry['status']}";

                $alreadySent = NotificationLog::where('notifiable_id', $car->user_id)
                    ->where('notifiable_type', get_class($car->user))
                    ->where('notification_type', $type)
                    ->where('data->car_id', $car->id)
                    ->whereDate('sent_at', today())
                    ->exists();

                if ($alreadySent) {
                    continue;
                }

                $car->user->notify(new MaintenanceDueNotification($car, $entry['record'], $entry['status']));

                NotificationLog::create([
                    'notifiable_id' => $car->user_id,
                    'notifiable_type' => get_class($car->user),
                    'notification_type' => $type,
                    'data' => ['car_id' => $car->id, 'maintenance_type' => $key],
                    'sent_at' => now(),
                ]);

                $sent++;
            }
        });

        $this->info("{$sent} maintenance notification(s) sent.");

        return self::SUCCESS;
    }
}
