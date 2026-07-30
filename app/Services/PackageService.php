<?php

namespace App\Services;

use App\Models\Package;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class PackageService
{
    public function list(bool $activeOnly = false): LengthAwarePaginator
    {
        $query = $activeOnly ? Package::active() : Package::query();

        return $query->latest()->paginate(config('pagination.default_size'));
    }

    public function create(array $data): Package
    {
        $data['is_active'] = $data['is_active'] ?? true;

        return Package::create($data);
    }

    public function update(Package $package, array $data): Package
    {
        $package->update($data);

        return $package;
    }

    public function deactivate(Package $package): void
    {
        $package->update(['is_active' => false]);
    }

    public function activate(Package $package): void
    {
        $package->update(['is_active' => true]);
    }

    public function delete(Package $package): void
    {
        if ($package->users()->exists()) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'package' => ['Cannot delete a package that has active subscribers. Deactivate it instead.'],
            ]);
        }

        $package->delete();
    }
}
