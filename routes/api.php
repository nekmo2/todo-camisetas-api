<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CamisetaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\TallaController;

Route::apiResource('camisetas', CamisetaController::class);
Route::apiResource('clientes', ClienteController::class);
Route::apiResource('tallas', TallaController::class);

/*
|--------------------------------------------------------------------------
| Relación Camiseta ↔ Tallas
|--------------------------------------------------------------------------
*/

Route::get(
    'camisetas/{id}/tallas',
    [CamisetaController::class, 'tallas']
);

Route::post(
    'camisetas/{id}/tallas',
    [CamisetaController::class, 'agregarTalla']
);
