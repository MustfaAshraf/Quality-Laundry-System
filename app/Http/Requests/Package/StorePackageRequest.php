<?php

namespace App\Http\Requests\Package;

use App\Enums\PackageType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route gated by role:admin middleware
    }

    public function rules(): array
    {
        return [
            'name'       => ['required', 'string', 'max:255'],
            'type'       => ['required', Rule::in([
                PackageType::WASH_AND_IRON->value,
                PackageType::IRONING_ONLY->value,
            ])],
            'bags_count' => ['required', 'integer', 'min:1'],
            'price'      => ['required', 'numeric', 'min:0'],
            'is_active'  => ['sometimes', 'boolean'],
        ];
    }
}