<?php

use App\Http\Controllers\CnpjConsultaController;
use App\Http\Controllers\EmpresaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/cnpj/{cnpj}', CnpjConsultaController::class)
    ->where('cnpj', '[A-Za-z0-9./-]+')
    ->name('cnpj.consultar');

Route::apiResource('empresas', EmpresaController::class);
