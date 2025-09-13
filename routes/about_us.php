<?php


use App\Http\Controllers\AboutUs\AboutUsController;
use App\Http\Controllers\AboutUs\DashboardAboutUsController;
use Illuminate\Support\Facades\Route;

Route::get('about_us', [AboutUsController::class, 'index']);

Route::prefix('dashboard/about_us')->middleware('hasPermission:about_us')->group(function () {
    Route::get('/', [DashboardAboutUsController::class, 'index']);
    Route::post('/', [DashboardAboutUsController::class, 'update']);
});
