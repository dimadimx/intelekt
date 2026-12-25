<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\HistoryController;
use Illuminate\Support\Facades\Route;

Route::post('login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('user', [AuthController::class, 'user']);

    Route::get('histories', [HistoryController::class, 'index']);
    Route::post('histories', [HistoryController::class, 'store']);
    Route::get('histories/{history}/file', [HistoryController::class, 'file'])->where('history', '[0-9]+');
});
