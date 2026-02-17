<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookingApiController;
use App\Http\Controllers\Api\CustomerApiController;
use App\Http\Controllers\Api\InstallmentApiController;
use App\Http\Controllers\Api\LeadApiController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function (): void {
    Route::apiResource('leads', LeadApiController::class);
    Route::apiResource('customers', CustomerApiController::class);
    Route::apiResource('bookings', BookingApiController::class);
    Route::apiResource('installments', InstallmentApiController::class)->only(['index', 'store', 'show']);
});
