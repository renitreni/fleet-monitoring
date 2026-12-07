<?php

namespace App\Notifications;

use App\Models\Car;
use App\Models\MaintenanceRecord;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MaintenanceDueNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Car $car,
        public MaintenanceRecord $record,
        public string $status,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $label = $this->record->type->label();
        $vehicle = "{$this->car->year} {$this->car->make} {$this->car->model}";
        $overdue = $this->status === 'overdue';

        $message = (new MailMessage)
            ->subject($overdue ? "{$label} overdue for your {$vehicle}" : "{$label} due soon for your {$vehicle}")
            ->greeting("Hello {$notifiable->name},")
            ->line($overdue ? "Your {$label} item is overdue." : "Your {$label} item is coming up soon.")
            ->line("Vehicle: {$vehicle}");

        if ($this->record->next_due_date) {
            $message->line("Next due date: {$this->record->next_due_date->format('M j, Y')}");
        }

        if ($this->record->next_due_mileage !== null) {
            $message->line("Next due mileage: {$this->record->next_due_mileage} km");
        }

        return $message->action('View Car', route('cars.show', $this->car));
    }
}
