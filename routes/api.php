<?php

use App\Http\Controllers\Api\AddressController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PaymentMethodController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ProfileController;
use Illuminate\Support\Facades\Route;

// Login / Register
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/home', [HomeController::class, 'index']);               // Home
    Route::get('/products', [ProductController::class, 'index']);        // Search / kategori
    Route::get('/products/{product}', [ProductController::class, 'show']); // Product detail

    Route::get('/orders', [OrderController::class, 'index']);            // My Orders
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders/{order}', [OrderController::class, 'show']);

    Route::get('/profile', [ProfileController::class, 'show']);          // Profile
    Route::post('/profile', [ProfileController::class, 'update']);

    Route::apiResource('addresses', AddressController::class)->except('show');          // Delivery Address
    Route::apiResource('payment-methods', PaymentMethodController::class)->only(['index', 'store', 'destroy']); // Payment Method
});
