<?php

use App\Http\Controllers\Partner\DashboardPartnerController;
use App\Http\Controllers\Partner\PartnerController;
use Illuminate\Support\Facades\Route;

Route::prefix('partner')->group(function () {
    Route::get('/', [PartnerController::class, 'index']);
});

Route::prefix('dashboard/partner')->middleware('hasPermission:partner')->group(function () {
    Route::get('/', [DashboardPartnerController::class, 'index']);
    Route::get('{partner}', [DashboardPartnerController::class, 'show']);
    Route::post('/', [DashboardPartnerController::class, 'create']);
    Route::post('{partner}', [DashboardPartnerController::class, 'update']);
    Route::delete('{partner}', [DashboardPartnerController::class, 'destroy']);
});
