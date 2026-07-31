<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Setting\UpdateSettingsRequest;
use App\Services\SettingService;
use App\Traits\ApiResponseTrait;

class SettingController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected SettingService $settingService) {}

    public function update(UpdateSettingsRequest $request)
    {
        $settings = $this->settingService->updateMany($request->validated('settings'));

        return $this->jsendSuccess($settings);
    }
}
