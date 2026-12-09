<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/register' , [AuthController::class , 'register']);
Route::post('/login' , [AuthController::class , 'login'])->middleware('throttle:5,1');
Route::middleware('auth:sanctum')->group( function() { 

Route::post('/logout' , [AuthController::class , 'logout']);
Route::get('/me' , [AuthController::class , 'me']);
});

Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {
    Route::get('/stats', function () {
        return response()->json(['message' => 'Welcome, admin']);
    });
});