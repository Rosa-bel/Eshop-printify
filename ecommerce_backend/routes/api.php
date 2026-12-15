<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PrintifyController;
use App\Http\Controllers\StorefrontController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PayPalController;

Route::middleware('auth')->group(function () {
    Route::post('/paypal/pay', [PayPalController::class, 'createPayment'])->name('paypal.pay');
    Route::get('/paypal/success', [PayPalController::class, 'success'])->name('paypal.success');
    Route::get('/paypal/cancel', [PayPalController::class, 'cancel'])->name('paypal.cancel');
});

Route::post('/paypal/webhook', [PayPalController::class, 'webhook'])->name('paypal.webhook');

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
    Route::post('/orders/{order}/dev/confirm-payment', [OrderController::class, 'simulatePayment'])->name('api.orders.dev.confirm-payment');
});

Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {
    Route::get('/stats', function () {
        return response()->json(['message' => 'Welcome, admin']);
    });
});
