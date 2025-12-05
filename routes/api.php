<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubastaController;
use App\Http\Controllers\OfertaController;

Route::middleware('api')->group(function () {
    // Rutas de Subastas
    Route::get('/subastas', [SubastaController::class, 'index']);
    Route::post('/subastas', [SubastaController::class, 'store']);
    Route::get('/subastas/{id}', [SubastaController::class, 'show']);

    // Rutas de Ofertas
    Route::get('/subastas/{subastaId}/ofertas', [OfertaController::class, 'index']);
    Route::post('/subastas/{subastaId}/ofertas', [OfertaController::class, 'store']);
    Route::get('/ofertas', [OfertaController::class, 'listadoTotal']);
});
