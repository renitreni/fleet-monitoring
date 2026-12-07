<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFuelLogRequest extends FormRequest
{
    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'filled_at' => ['required', 'date', 'before_or_equal:today'],
            'mileage' => ['required', 'integer', 'min:0'],
            'liters' => ['required', 'numeric', 'gt:0', 'max:9999'],
            'cost' => ['required', 'numeric', 'min:0', 'max:99999999'],
        ];
    }
}
