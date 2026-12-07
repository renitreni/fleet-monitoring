<?php

namespace App\Models;

use App\Enums\MaintenanceType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'car_id',
    'type',
    'performed_at',
    'mileage',
    'cost',
    'interval_months',
    'interval_mileage',
    'next_due_date',
    'next_due_mileage',
    'notes',
])]
class MaintenanceRecord extends Model
{
    use HasFactory;

    /**
     * @return array<string, mixed>
     */
    protected function casts(): array
    {
        return [
            'type' => MaintenanceType::class,
            'performed_at' => 'date',
            'next_due_date' => 'date',
            'mileage' => 'integer',
            'cost' => 'decimal:2',
            'interval_months' => 'integer',
            'interval_mileage' => 'integer',
            'next_due_mileage' => 'integer',
        ];
    }

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

    /**
     * Fill the next due date/mileage from the configured intervals,
     * falling back to the type defaults.
     */
    public function computeNextDue(): void
    {
        $months = $this->interval_months ?? $this->type->defaultIntervalMonths();
        $distance = $this->interval_mileage ?? $this->type->defaultIntervalMileage();

        $this->next_due_date = $this->performed_at->copy()->addMonths($months);
        $this->next_due_mileage = $distance !== null && $this->mileage !== null
            ? $this->mileage + $distance
            : null;
    }
}
