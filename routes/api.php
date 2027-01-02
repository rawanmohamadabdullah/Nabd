<?php

use App\Http\Controllers\Api\V1\AuthController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function (): void {
    Route::post('register', [AuthController::class, 'register'])->name('register');
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:5,1,api-login')->name('login');

    Route::middleware(['auth:sanctum', 'role:donor'])->group(function (): void {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    });
});
