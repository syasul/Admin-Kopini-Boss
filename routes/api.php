<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;

// Public routes
Route::post('/login', [ApiController::class, 'login']);
Route::get('/settings', [ApiController::class, 'getSettings']);
Route::get('/categories', [ApiController::class, 'getCategories']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::get('/products', [ApiController::class, 'getProducts']);
    Route::get('/tables', [ApiController::class, 'getTables']);
    Route::post('/orders', [ApiController::class, 'submitOrder']);
    Route::post('/shifts/start', [ApiController::class, 'startShift']);
    Route::post('/shifts/{id}/end', [ApiController::class, 'endShift']);
});
