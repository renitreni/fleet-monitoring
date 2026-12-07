<?php

namespace App\Services;

use App\Enums\MaintenanceType;
use App\Models\Car;
use App\Models\MaintenanceRecord;

class MaintenanceStatuses
{
    public const DUE_SOON_DAYS = 14;

    public const DUE_SOON_MILEAGE = 500;

    /**
     * Status of each maintenance type that has been logged for the car,
     * based on its most recent record. Types never logged are omitted.
     *
     * @return array<string, array{type: MaintenanceType, record: MaintenanceRecord, status: string}>
     */
    public function for(Car $car): array
    {
        $latest = $car->maintenanceRecords()
            ->orderByDesc('performed_at')
            ->orderByDesc('id')
            ->get()
            ->unique(fn (MaintenanceRecord $record): string => $record->type->value);

        $statuses = [];

        foreach ($latest as $record) {
            $statuses[$record->type->value] = [
                'type' => $record->type,
                'record' => $record,
                'status' => $this->statusOf($car, $record),
            ];
        }

        return $statuses;
    }

    /**
     * @return 'ok'|'due_soon'|'overdue'
     */
    public function statusOf(Car $car, MaintenanceRecord $record): string
    {
        $dueDate = $record->next_due_date;
        $dueMileage = $record->next_due_mileage;

        if (($dueDate && $dueDate->isPast() && ! $dueDate->isToday())
            || ($dueMileage !== null && $car->current_mileage >= $dueMileage)) {
            return 'overdue';
        }

        if (($dueDate && now()->gte($dueDate->copy()->subDays(self::DUE_SOON_DAYS)))
            || ($dueMileage !== null && $car->current_mileage >= $dueMileage - self::DUE_SOON_MILEAGE)) {
            return 'due_soon';
        }

        return 'ok';
    }
}
