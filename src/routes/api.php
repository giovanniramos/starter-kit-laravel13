<?php

declare(strict_types=1);

use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\Integrations\BrasilApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/cnpj/{cnpj}', [BrasilApiController::class, 'cnpj'])
    ->where('cnpj', '[A-Za-z0-9./-]+')
    ->name('cnpj.consultar');

Route::apiResource('empresas', EmpresaController::class);
