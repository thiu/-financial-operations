<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use Illuminate\Foundation\Http\Middleware\HandlePrecognitiveRequests;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {

    Route::get('/', [AuthenticatedSessionController::class, 'create'])
                ->name('login.form');

    Route::post('login', [AuthenticatedSessionController::class, 'store'])
                ->name('login')
                ->middleware([HandlePrecognitiveRequests::class]);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
                ->name('password.request')->middleware(HandlePrecognitiveRequests::class);

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
                ->name('password.email')->middleware(HandlePrecognitiveRequests::class);

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
                ->name('password.reset')->middleware(HandlePrecognitiveRequests::class);

    Route::post('reset-password', [NewPasswordController::class, 'store'])
                ->name('password.store')->middleware(HandlePrecognitiveRequests::class);
});

Route::middleware('auth')->group(function () {
    Route::put('password', [PasswordController::class, 'update'])
                ->name('password.update')
                ->middleware([HandlePrecognitiveRequests::class]);

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
                ->name('logout');
});
