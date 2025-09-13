<?php

use App\Http\Controllers\Hero\DashboardHeroController;
use App\Http\Controllers\Hero\HeroController;
use Illuminate\Support\Facades\Route;

Route::get('hero', [HeroController::class, 'index']);

Route::prefix('dashboard/hero')->middleware('hasPermission:hero')->group(function () {
    Route::get('/', [DashboardHeroController::class, 'index']);
    Route::get('{hero}', [DashboardHeroController::class, 'show']);
    Route::post('/', [DashboardHeroController::class, 'create']);
    Route::post('{hero}', [DashboardHeroController::class, 'update']);
    Route::delete('{hero}', [DashboardHeroController::class, 'delete']);
});
