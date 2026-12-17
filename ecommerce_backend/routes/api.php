<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PrintifyController;
use App\Http\Controllers\StorefrontController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

// The public catalogue is intentionally available without Sanctum auth.
Route::get('/products', [PrintifyController::class, 'getProducts'])->name('api.products.index');

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::get('/products/{product}', [StorefrontController::class, 'getProductDetails'])->name('api.products.show');
    Route::post('/orders', [OrderController::class, 'store'])->name('api.orders.store');
    Route::post('/orders/{order}/paypal', [OrderController::class, 'createPaypalOrder'])->name('api.orders.paypal.create');
    Route::post('/orders/{order}/paypal/capture', [OrderController::class, 'capturePaypalOrder'])->name('api.orders.paypal.capture');
});

Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {
    Route::get('/stats', function () {
        return response()->json(['message' => 'Welcome, admin']);
    });
});
