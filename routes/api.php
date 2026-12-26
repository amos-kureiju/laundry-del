<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\OrderApiController;
use Illuminate\Support\Facades\Route;

// Public API endpoints
Route::post('/login', [AuthApiController::class, 'login'])->name('api.login');
Route::get('/catalog', [AuthApiController::class, 'catalog'])->name('api.catalog');

// Sanctum-authenticated API endpoints
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthApiController::class, 'me'])->name('api.me');
    Route::post('/logout', [AuthApiController::class, 'logout'])->name('api.logout');

    Route::apiResource('orders', OrderApiController::class)->names([
        'index' => 'api.orders.index',
        'store' => 'api.orders.store',
        'show' => 'api.orders.show',
        'update' => 'api.orders.update',
        'destroy' => 'api.orders.destroy',
    ]);
});