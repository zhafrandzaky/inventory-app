<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    // Public auth routes
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login',    [AuthController::class, 'login']);

    // Protected routes — require valid Sanctum token
    Route::middleware('auth:sanctum')->group(function () {

        // Category routes — destroy requires admin role
        Route::apiResource('categories', CategoryController::class)
            ->except(['destroy']);
        Route::delete('categories/{category}', [CategoryController::class, 'destroy'])
            ->middleware('role:admin');

        // Item routes — destroy requires admin role
        Route::apiResource('items', ItemController::class)
            ->except(['destroy']);
        Route::delete('items/{item}', [ItemController::class, 'destroy'])
            ->middleware('role:admin');
    });
});
