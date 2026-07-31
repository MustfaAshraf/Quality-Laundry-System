<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Subscription\AssignPackageRequest;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\Package;
use App\Models\User;
use App\Services\UserService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class UserController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected UserService $userService) {}

    public function index(Request $request)
    {
        $users = $this->userService->list($request->input('role'));

        return $this->jsendSuccess([
            'users'      => UserResource::collection($users),
            'pagination' => [
                'current_page' => $users->currentPage(),
                'last_page'    => $users->lastPage(),
                'total'        => $users->total(),
            ],
        ]);
    }

    public function store(StoreUserRequest $request)
    {
        $user = $this->userService->create($request->validated());

        return $this->jsendSuccess(new UserResource($user), 201);
    }

    public function show(User $user)
    {
        return $this->jsendSuccess(new UserResource($user));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $user = $this->userService->update($user, $request->validated());

        return $this->jsendSuccess(new UserResource($user));
    }

    public function suspend(User $user)
    {
        $this->userService->suspend($user);

        return $this->jsendSuccess(['message' => 'User suspended successfully.']);
    }

    public function activate(User $user)
    {
        $this->userService->activate($user);
        return $this->jsendSuccess(['message' => 'User activated successfully.']);
    }

    public function forceDelete(User $user)
    {
        $this->userService->delete($user);

        return $this->jsendSuccess(['message' => 'User permanently deleted.']);
    }

    public function assignPackage(AssignPackageRequest $request, User $user)
    {
        $package = Package::findOrFail($request->validated('package_id'));

        $user = $this->userService->assignPackage($user, $package);

        return $this->jsendSuccess(new UserResource($user));
    }
}
