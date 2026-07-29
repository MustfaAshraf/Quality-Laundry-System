<?php

namespace App\Http\Requests\Driver;

use App\Enums\DriverStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'driver_status' => ['required', Rule::in([
                DriverStatus::AVAILABLE->value,
                DriverStatus::BUSY->value,
                // Deliberately excluding OFFLINE here
            ])],
        ];
    }
}
