<?php

use App\Http\Controllers\Review\DashboardReviewController;
use App\Http\Controllers\Review\ReviewController;
use Illuminate\Support\Facades\Route;

Route::prefix('review')->group(function () {
    Route::get('/', [ReviewController::class, 'index']);
});

Route::prefix('dashboard/review')->middleware('hasPermission:review')->group(function () {
    Route::get('/', [DashboardReviewController::class, 'index']);
    Route::get('{review}', [DashboardReviewController::class, 'show']);
    Route::post('/', [DashboardReviewController::class, 'create']);
    Route::post('{review}', [DashboardReviewController::class, 'update']);
    Route::delete('{review}', [DashboardReviewController::class, 'destroy']);
});
