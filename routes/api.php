<?php

use App\Http\Controllers\Api\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Api\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Api\V1\AvailabilityController;
use App\Http\Controllers\Api\V1\MenuController;
use App\Http\Controllers\Api\V1\ReservationController;
use App\Http\Controllers\Api\V1\RestaurantController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('menu', [MenuController::class, 'index']);
    Route::get('restaurant', [RestaurantController::class, 'show']);
    Route::get('availability/check', [AvailabilityController::class, 'check']);
    Route::get('availability/slots', [AvailabilityController::class, 'slots']);
    Route::post('reservations', [ReservationController::class, 'store']);
});

Route::prefix('v1/admin')->group(function () {
    Route::post('login', [AdminAuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [AdminAuthController::class, 'logout']);
        Route::get('reservations/today', [AdminReservationController::class, 'today']);
        Route::get('reservations', [AdminReservationController::class, 'index']);
        Route::patch('reservations/{reservation}/status', [AdminReservationController::class, 'updateStatus']);
    });
});
