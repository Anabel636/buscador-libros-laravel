<?php

use App\Http\Controllers\LibroController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('libros.index');
});

Route::get('/libros', [LibroController::class, 'index'])
    ->name('libros.index');