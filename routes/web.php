<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ClientSignalController;
use App\Http\Controllers\ClientStatisticController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Authentication routes
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [RegisterController::class, 'register']);

Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');

Route::get('email/verify', [VerificationController::class, 'show'])->name('verification.notice');
Route::get('email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->name('verification.verify');
Route::post('email/resend', [VerificationController::class, 'resend'])->name('verification.resend');

Route::get('/', [HomeController::class, 'index'])->middleware('verified');
Route::get('/home', [HomeController::class, 'index'])->name('home')->middleware('verified');

Route::resource('users', UserController::class)->middleware('auth');

Route::get('clients/sync', [ClientController::class, 'sync'])->name('clients.sync')->middleware('auth');
Route::get('clients/export', [ClientController::class, 'export'])->name('clients.export')->middleware('auth');
Route::get('clients/updateSignal/{id}', [ClientController::class, 'updateSignal'])->name('clients.updateSignal')->middleware('auth');
Route::resource('clients', ClientController::class)->middleware('auth');

Route::post('clientStatistics/sync', [ClientStatisticController::class, 'syncSessions'])->name('clientStatistics.syncSessions')->middleware('auth');
Route::resource('clientStatistics', ClientStatisticController::class)->middleware('auth');

Route::get('jobs', [JobController::class, 'index'])->name('JobController.index')->middleware('auth');
Route::post('jobs/lists', [JobController::class, 'ajaxUpdate'])->name('JobController.ajaxUpdate')->middleware('auth');

Route::get('clientSignals/updates', [ClientSignalController::class, 'updateSignals'])->name('clientSignals.updateSignals')->middleware('auth');
Route::resource('clientSignals', ClientSignalController::class)->middleware('auth');

Route::get('histories/{history}/file', [HistoryController::class, 'file'])->name('histories.file')->middleware('auth');
Route::get('histories', [HistoryController::class, 'index'])->name('histories.index')->middleware('auth');
Route::get('histories/{history}', [HistoryController::class, 'show'])->name('histories.show')->middleware('auth');
