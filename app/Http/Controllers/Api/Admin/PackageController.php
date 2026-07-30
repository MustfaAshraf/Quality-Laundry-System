<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Package\StorePackageRequest;
use App\Http\Requests\Package\UpdatePackageRequest;
use App\Http\Resources\PackageResource;
use App\Models\Package;
use App\Services\PackageService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected PackageService $packageService) {}

    public function index(Request $request)
    {
        $packages = $this->packageService->list($request->boolean('active_only'));

        return $this->jsendSuccess([
            'packages'   => PackageResource::collection($packages),
            'pagination' => [
                'current_page' => $packages->currentPage(),
                'last_page'    => $packages->lastPage(),
                'total'        => $packages->total(),
            ],
        ]);
    }

    public function store(StorePackageRequest $request)
    {
        $package = $this->packageService->create($request->validated());

        return $this->jsendSuccess(new PackageResource($package), 201);
    }

    public function show(Package $package)
    {
        return $this->jsendSuccess(new PackageResource($package));
    }

    public function update(UpdatePackageRequest $request, Package $package)
    {
        $package = $this->packageService->update($package, $request->validated());

        return $this->jsendSuccess(new PackageResource($package));
    }

    public function deactivate(Package $package)
    {
        $this->packageService->deactivate($package);

        return $this->jsendSuccess(['Package deactivated successfully.']);
    }

    public function activate(Package $package)
    {
        $this->packageService->activate($package);
        return $this->jsendSuccess(['Package activated successfully.']);
    }

    public function destroy(Package $package)
    {
        $this->packageService->delete($package);

        return $this->jsendSuccess(['message' => 'Package deleted successfully.']);
    }
}
