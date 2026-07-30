<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PackageResource;
use App\Services\PackageService;
use App\Traits\ApiResponseTrait;

class PackageController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected PackageService $packageService) {}

    public function index()
    {
        $packages = $this->packageService->list(activeOnly: true);

        return $this->jsendSuccess([
            'packages' => PackageResource::collection($packages),
        ]);
    }
}