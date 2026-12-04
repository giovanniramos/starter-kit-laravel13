<?php

declare(strict_types=1);

use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\Integrations\BrasilApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function (): void {
    Route::get('/user', function (Request $request) {
        return $request->user();
    })->middleware('auth:sanctum')->name('user');

    Route::get('/cnpj/{cnpj}', [BrasilApiController::class, 'cnpj'])
        ->where('cnpj', '[A-Za-z0-9./-]+')
        ->name('cnpj.consultar');

    Route::get('/cep/{cep}', [BrasilApiController::class, 'cep'])
        ->where('cep', '[0-9.-]+')
        ->name('cep.consultar');

    Route::apiResource('empresas', EmpresaController::class);
});
