<?php

namespace App\Http\Requests\Package;

use App\Enums\PackageType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'       => ['sometimes', 'string', 'max:255'],
            'type'       => ['sometimes', Rule::in([
                PackageType::WASH_AND_IRON->value,
                PackageType::IRONING_ONLY->value,
            ])],
            'bags_count' => ['sometimes', 'integer', 'min:1'],
            'price'      => ['sometimes', 'numeric', 'min:0'],
            'is_active'  => ['sometimes', 'boolean'],
        ];
    }
}