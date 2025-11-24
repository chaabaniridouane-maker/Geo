<?php

use App\Http\Controllers\Api\LocationApiController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/locations', [LocationApiController::class, 'index']);
    Route::post('/locations', [LocationApiController::class, 'store']);
    Route::put('/locations/{location}', [LocationApiController::class, 'update']);
    Route::delete('/locations/{location}', [LocationApiController::class, 'destroy']);
});
