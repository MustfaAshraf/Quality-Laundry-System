<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Admin\UserController;
use App\Http\Controllers\Api\Driver\DriverController;
use App\Http\Controllers\Api\PackageController as PublicPackageController;
use App\Http\Controllers\Api\Admin\PackageController;
use App\Http\Controllers\Api\SettingController as PublicSettingController;
use App\Http\Controllers\Api\Admin\SettingController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/packages', [PublicPackageController::class, 'index']);
Route::get('/settings', [PublicSettingController::class, 'index']);

Route::middleware(['auth:sanctum', 'active'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);
});

Route::middleware(['auth:sanctum', 'active', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/users', [UserController::class, 'index']);
    Route::post('/users', [UserController::class, 'store']);
    Route::get('/users/{user}', [UserController::class, 'show']);
    Route::put('/users/{user}', [UserController::class, 'update']);
    Route::put('/users/{user}/assign-package', [UserController::class, 'assignPackage']);
    Route::put('/users/{user}/suspend', [UserController::class, 'suspend']); // suspends, doesn't hard-delete
    Route::put('/users/{user}/activate', [UserController::class, 'activate']);
    Route::delete('/users/{user}/force', [UserController::class, 'forceDelete']); // permanent delete (dangerous)

    Route::get('/packages', [PackageController::class, 'index']);
    Route::post('/packages', [PackageController::class, 'store']);
    Route::get('/packages/{package}', [PackageController::class, 'show']);
    Route::put('/packages/{package}', [PackageController::class, 'update']);
    Route::put('/packages/{package}/deactivate', [PackageController::class, 'deactivate']);
    Route::put('/packages/{package}/activate', [PackageController::class, 'activate']);
    Route::delete('/packages/{package}', [PackageController::class, 'destroy']);

    Route::put('/settings', [SettingController::class, 'update']);
});


Route::middleware(['auth:sanctum', 'active', 'role:driver'])->prefix('driver')->group(function () {
    Route::get('/tasks', [DriverController::class, 'tasks']);
    Route::put('/status', [DriverController::class, 'updateStatus']);
});
