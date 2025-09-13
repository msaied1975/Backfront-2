<?php

use App\Http\Controllers\Brand\BrandController;
use App\Http\Controllers\Brand\DashboardBrandController;
use Illuminate\Support\Facades\Route;

Route::prefix('brand')->group(function () {
    Route::get('/', [BrandController::class, 'index']);
});

Route::prefix('dashboard/brand')->middleware('hasPermission:brand')->group(function () {
    Route::get('/', [DashboardBrandController::class, 'index']);
    Route::get('{brand}', [DashboardBrandController::class, 'show']);
    Route::post('/', [DashboardBrandController::class, 'create']);
    Route::post('{brand}', [DashboardBrandController::class, 'update']);
    Route::delete('{brand}', [DashboardBrandController::class, 'destroy']);
});
