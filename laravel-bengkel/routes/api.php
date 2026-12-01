<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LayananMaintenanceApiController;

Route::prefix('bengkel')->group(function () {
    Route::get('/', [LayananMaintenanceApiController::class, 'index']);
    Route::get('/{id}', [LayananMaintenanceApiController::class, 'show']);
    Route::post('/', [LayananMaintenanceApiController::class, 'store']);
    Route::put('/{id}', [LayananMaintenanceApiController::class, 'update']);
    Route::delete('/{id}', [LayananMaintenanceApiController::class, 'destroy']);
});