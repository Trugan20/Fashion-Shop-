<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BlogController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public API Routes
Route::prefix('v1')->group(function () {
    // Authentication - Public
    Route::post('/login', [AuthController::class, 'login']);
    
    // Blog - Public (View, Search, Sort)
    Route::get('/blogs', [BlogController::class, 'index']);
    Route::get('/blogs/search', [BlogController::class, 'search']);
    Route::get('/blogs/{blog}', [BlogController::class, 'show']);
});

// Private API Routes (Require Authentication)
Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
    // Authentication - Private
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    
    // Blog - Private (Create, Update, Delete, Upload)
    Route::post('/blogs', [BlogController::class, 'store']);
    Route::put('/blogs/{blog}', [BlogController::class, 'update']);
    Route::delete('/blogs/{blog}', [BlogController::class, 'destroy']);
    Route::post('/blogs/{blog}/upload', [BlogController::class, 'upload']);
});


