<?php

namespace App\Http\Requests;

use App\Enums\MaintenanceType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMaintenanceRecordRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'type' => ['required', Rule::enum(MaintenanceType::class)],
            'performed_at' => ['required', 'date', 'before_or_equal:today'],
            'mileage' => ['nullable', 'integer', 'min:0'],
            'cost' => ['nullable', 'numeric', 'min:0', 'max:99999999'],
            'interval_months' => ['nullable', 'integer', 'min:1', 'max:120'],
            'interval_mileage' => ['nullable', 'integer', 'min:100', 'max:200000'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
