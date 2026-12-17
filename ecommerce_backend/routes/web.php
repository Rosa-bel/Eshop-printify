<?php

use App\Http\Controllers\Auth\WebAuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PrintifyController;
use App\Http\Controllers\StorefrontController;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('products.index');
})->name('home');

Route::get('/products', [PrintifyController::class, 'catalog'])->name('products.index');

Route::middleware('guest')->group(function () {
    Route::get('/login', [WebAuthController::class, 'createLogin'])->name('login');
    Route::post('/login', [WebAuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
    Route::get('/register', [WebAuthController::class, 'createRegister'])->name('register');
    Route::post('/register', [WebAuthController::class, 'register'])->name('register.store');
    Route::get('/forgot-password', [WebAuthController::class, 'createForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [WebAuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [WebAuthController::class, 'createResetPassword'])->name('password.reset');
    Route::post('/reset-password', [WebAuthController::class, 'resetPassword'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [WebAuthController::class, 'logout'])->name('logout');
    Route::get('/products/{product}', [StorefrontController::class, 'show'])->name('products.show');
    Route::get('/cart', [StorefrontController::class, 'cart'])->name('cart.index');
    Route::post('/cart/{product}', [StorefrontController::class, 'addToCart'])->name('cart.add');
    Route::patch('/cart/{key}', [StorefrontController::class, 'updateCart'])->name('cart.update');
    Route::delete('/cart/{key}', [StorefrontController::class, 'removeFromCart'])->name('cart.remove');
    Route::get('/checkout', [OrderController::class, 'checkoutForm'])->name('checkout.create');
    Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout.store');
    Route::post('/orders/{order}/paypal', [OrderController::class, 'payWithPaypal'])->name('orders.paypal.create');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/paypal/return', [OrderController::class, 'paypalReturn'])->name('paypal.return');
    Route::get('/paypal/cancel', [OrderController::class, 'paypalCancel'])->name('paypal.cancel');
});

Route::get('/test/printify/products', [PrintifyController::class, 'getProducts']);

Route::get('/test/printify/shops', function () {
    abort_unless(app()->environment(['local', 'testing']), 404);

    $token = config('services.printify.token');

    if (blank($token)) {
        return response()->json([
            'error' => 'Printify API token is not configured.',
            'setup' => 'Set PRINTIFY_API_TOKEN in your .env file.',
        ], 503);
    }

    try {
        $response = Http::withToken($token)
            ->withHeaders(['User-Agent' => 'Laravel Printify shops test endpoint'])
            ->acceptJson()
            ->timeout(15)
            ->get('https://api.printify.com/v1/shops.json');
    } catch (ConnectionException) {
        return response()->json([
            'error' => 'Could not connect to Printify. Try again shortly.',
        ], 502);
    }

    if ($response->failed()) {
        return response()->json([
            'error' => 'Printify rejected the request.',
            'printify_status' => $response->status(),
        ], 502);
    }

    return response()->json([
        'shops' => $response->json(),
    ]);
});
