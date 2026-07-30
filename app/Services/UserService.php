<?php

namespace App\Services;

use App\Enums\DriverStatus;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class UserService
{
    public function list(?string $role = null): LengthAwarePaginator
    {
        $query = User::query();

        if ($role) {
            $query->where('role', $role);
        }

        return $query->latest()->paginate(config('pagination.default_size'));
    }

    public function create(array $data): User
    {
        $data['is_active'] = $data['is_active'] ?? true;
        $user = User::create($data); // 'hashed' cast handles password hashing

        if ($user->role === UserRole::DRIVER) {
            $user->update(['driver_status' => DriverStatus::OFFLINE]);
        }

        return $user;
    }

    public function update(User $user, array $data): User
    {
        $user->update($data);

        return $user;
    }

    public function suspend(User $user): void
    {
        $user->update(['is_active' => false]);
    }

    public function activate(User $user): void
    {
        $user->update(['is_active' => true]);
    }

    public function delete(User $user): void
    {
        $user->delete();
    }
}
