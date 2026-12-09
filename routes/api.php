<?php

use App\Http\Controllers\Api\Admin\AllergenController;
use App\Http\Controllers\Api\Admin\CategoryController;
use App\Http\Controllers\Api\Admin\IngredientController;
use App\Http\Controllers\Api\Admin\ProductController;
use App\Http\Controllers\Api\Admin\ProductImageController;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Public\MenuController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('menu', MenuController::class);

    Route::prefix('auth')->group(function () {
        Route::post('login', [AuthController::class, 'login'])->middleware('throttle:5,1');

        Route::middleware('auth:sanctum')->group(function () {
            Route::post('logout', [AuthController::class, 'logout']);
            Route::get('me', [AuthController::class, 'me']);
        });
    });

    Route::prefix('admin')->middleware(['auth:sanctum', 'can:admin'])->group(function () {
        Route::apiResource('categories', CategoryController::class);
        Route::apiResource('ingredients', IngredientController::class);
        Route::get('allergens', AllergenController::class);
        Route::apiResource('products', ProductController::class);
        Route::post('products/{product}/image', [ProductImageController::class, 'store']);
        Route::delete('products/{product}/image', [ProductImageController::class, 'destroy']);
    });
});
