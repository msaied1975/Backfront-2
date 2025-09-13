<?php

use App\Http\Controllers\Service\DashboardServiceController;
use App\Http\Controllers\Service\ServiceController;
use Illuminate\Support\Facades\Route;

Route::prefix('service')->group(function () {
    Route::get('/', [ServiceController::class, 'index']);
});

Route::prefix('dashboard/service')->middleware('hasPermission:service')->group(function () {
    Route::get('/', [DashboardServiceController::class, 'index']);
    Route::get('{service}', [DashboardServiceController::class, 'show']);
    Route::post('/', [DashboardServiceController::class, 'create']);
    Route::post('{service}', [DashboardServiceController::class, 'update']);
    Route::delete('{service}', [DashboardServiceController::class, 'destroy']);
});
