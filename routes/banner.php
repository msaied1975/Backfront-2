<?php

use App\Http\Controllers\Banner\BannerController;
use App\Http\Controllers\Banner\DashboardBannerController;
use Illuminate\Support\Facades\Route;

Route::prefix('banner')->group(function () {
    Route::get('/products', [BannerController::class, 'products']);
    Route::get('/about-us', [BannerController::class, 'aboutUs']);
    Route::get('/contact-us', [BannerController::class, 'contactUs']);
});

Route::prefix('dashboard/banner')->middleware('hasPermission:banner')->group(function () {
    Route::get('/', [DashboardBannerController::class, 'index']);
    Route::post('/', [DashboardBannerController::class, 'update']);
});
