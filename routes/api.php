<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PaketRentalController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    // Tanpa token
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')->name('login');
    Route::apiResource('paket-rental', PaketRentalController::class)
        ->only(['index', 'store', 'show']);

    // Wajib token + role + policy
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::put('/paket-rental/{paket_rental}', [PaketRentalController::class, 'update'])
            ->middleware('role:admin,staff')
            ->can('update', 'paket_rental')
            ->name('paket-rental.update');

        Route::delete('/paket-rental/{paket_rental}', [PaketRentalController::class, 'destroy'])
            ->middleware('role:admin')
            ->can('delete', 'paket_rental')
            ->name('paket-rental.destroy');
    });
});