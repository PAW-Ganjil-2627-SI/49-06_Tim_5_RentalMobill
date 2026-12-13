<?php

use App\Http\Controllers\Api\PelangganController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    Route::apiResource('pelanggan', PelangganController::class);
});
