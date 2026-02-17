<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InstallmentController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\PlotController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect('/dashboard'));

Route::middleware(['auth'])->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('leads', LeadController::class);
    Route::resource('customers', CustomerController::class);
    Route::resource('plots', PlotController::class);
    Route::resource('bookings', BookingController::class);

    Route::post('installments', [InstallmentController::class, 'store'])->name('installments.store');
    Route::get('reports', [DashboardController::class, 'reports'])->name('reports.index');
});
