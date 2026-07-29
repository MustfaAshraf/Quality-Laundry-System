<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Validation\ValidationException;

class DriverService
{
    public function getTasks(User $driver): LengthAwarePaginator
    {
        return $driver->tasksAsDriver()->latest()->paginate(config('pagination.default_size'));
    }

    public function updateStatus(User $driver, string $status): User
    {
        $driver->update(['driver_status' => $status]);

        return $driver;
    }
}
