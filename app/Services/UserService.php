<?php

namespace App\Services;

use App\Enums\DriverStatus;
use App\Enums\UserRole;
use App\Models\Package;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;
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

    public function assignPackage(User $user, Package $package): User
    {
        if ($user->role !== UserRole::CUSTOMER) {
            throw ValidationException::withMessages([
                'user' => ['Only customer accounts can be assigned a subscription package.'],
            ]);
        }

        if (! $package->is_active) {
            throw ValidationException::withMessages([
                'package_id' => ['This package is not currently available for assignment.'],
            ]);
        }

        $user->update([
            'active_package_id'  => $package->id,
            'bags_balance'       => $user->bags_balance + $package->bags_count,
            'package_expires_at' => Carbon::now()->addDays(30),
        ]);

        return $user->fresh();
    }
}
