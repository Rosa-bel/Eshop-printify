<?php

use App\Http\Controllers\PrintifyController;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('products.index');
})->name('home');

Route::get('/products', [PrintifyController::class, 'catalog'])->name('products.index');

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
