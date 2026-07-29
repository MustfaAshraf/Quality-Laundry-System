<?php

namespace App\Http\Controllers\Api\Driver;

use App\Http\Controllers\Controller;
use App\Http\Requests\Driver\UpdateStatusRequest;
use App\Http\Resources\UserResource;
use App\Services\DriverService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected DriverService $driverService) {}

    public function tasks(Request $request)
    {
        $tasks = $this->driverService->getTasks($request->user());

        return $this->jsendSuccess([
            'tasks'      => $tasks->items(), // will become an OrderResource collection once Dev 1 builds it
            'pagination' => [
                'current_page' => $tasks->currentPage(),
                'last_page'    => $tasks->lastPage(),
                'total'        => $tasks->total(),
            ],
        ]);
    }

    public function updateStatus(UpdateStatusRequest $request)
    {
        $driver = $this->driverService->updateStatus(
            $request->user(),
            $request->validated('driver_status')
        );

        return $this->jsendSuccess(new UserResource($driver));
    }
}
