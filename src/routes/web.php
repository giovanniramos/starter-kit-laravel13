<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::view('/', 'empresas.index')->name('empresas.index');
