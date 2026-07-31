<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\SettingService;
use App\Traits\ApiResponseTrait;

class SettingController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected SettingService $settingService) {}

    public function index()
    {
        return $this->jsendSuccess($this->settingService->getAll());
    }
}
