<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Movies\MoviesController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::prefix('movies')->group(function () {
    Route::get('/list', [MoviesController::class, 'index']);
    Route::get('/{movie}', [MoviesController::class, 'show']);

    Route::middleware('auth:api')->group(function () {
        Route::post('/store', [MoviesController::class, 'store']);
        Route::put('/{movie}', [MoviesController::class, 'update']);
        Route::delete('/{movie}', [MoviesController::class, 'destroy']);
    });
});
