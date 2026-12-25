<?php

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::post('login', 'AuthController@login');

Route::middleware('auth:api')->group(function () {
    Route::post('logout', 'AuthController@logout');
    Route::get('user', 'AuthController@user');

    Route::get('histories', 'HistoryController@index');
    Route::post('histories', 'HistoryController@store');
    Route::get('histories/{history}/file', 'HistoryController@file')->where('history', '[0-9]+');
});
