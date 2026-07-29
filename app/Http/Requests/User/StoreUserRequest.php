<?php

namespace App\Http\Requests\User;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route already gated by role:admin middleware
    }

    public function rules(): array
    {
        return [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'unique:users,email'],
            'phone'    => ['nullable', 'string', 'unique:users,phone'],
            'password' => ['required', 'string', 'min:8'],
            'address'  => ['nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'], // admin CAN optionally create a pre-suspended account
            'role'     => ['required', Rule::in([
                UserRole::CUSTOMER->value,
                UserRole::DRIVER->value,
                UserRole::ADMIN->value, // admin CAN create other admins here — this is the trusted, gated path
            ])],
        ];
    }
}
