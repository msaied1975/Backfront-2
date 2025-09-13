<?php

use App\Http\Controllers\Category\CategoryController;
use App\Http\Controllers\Category\DashboardCategoryController;
use App\Http\Controllers\Product\DashboardProductController;
use App\Http\Controllers\Product\ProductController;
use Illuminate\Support\Facades\Route;

Route::prefix('product')->group(function () {
    Route::get('/', [ProductController::class, 'index']);
    Route::get('/featured', [ProductController::class, 'featured']);
});

Route::prefix('dashboard/product')->middleware('hasPermission:product')->group(function () {
    Route::get('/', [DashboardProductController::class, 'index']);
    Route::get('{product}', [DashboardProductController::class, 'show']);
    Route::post('/', [DashboardProductController::class, 'create']);
    Route::post('{product}', [DashboardProductController::class, 'update']);
    Route::delete('{product}', [DashboardProductController::class, 'destroy']);
});

Route::get('/category', [CategoryController::class, 'index']);

Route::prefix('dashboard/category')->middleware('hasPermission:category')->group(function () {
    Route::get('/', [DashboardCategoryController::class, 'index']);
});
