<?php

use App\Http\Controllers\Api\V1\BukuController;
use App\Http\Controllers\Api\V1\TokenController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')
    ->middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
        Route::apiResource('buku', BukuController::class)
            ->parameters(['buku' => 'buku'])
            ->only(['index', 'show'])
            ->middleware('abilities:buku:read');

        Route::apiResource('buku', BukuController::class)
            ->parameters(['buku' => 'buku'])
            ->only(['store', 'update', 'destroy'])
            ->middleware('abilities:buku:write');

        Route::delete('token', [TokenController::class, 'destroy'])
            ->name('token.destroy');
    });