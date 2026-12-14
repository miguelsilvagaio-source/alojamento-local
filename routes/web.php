<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlojamentoController;
use App\Http\Controllers\CidadeController;

// Página inicial
Route::get('/', function () {
    return redirect()->route('alojamentos.index');
})->name('home');

// Listagem de alojamentos
Route::get('/alojamentos', [AlojamentoController::class, 'index'])
    ->name('alojamentos.index');

// Detalhes de um alojamento
Route::get('/alojamentos/{id}', [AlojamentoController::class, 'show'])
    ->whereNumber('id')
    ->name('alojamentos.show');

// Detalhes de uma cidade e respetivos alojamentos
Route::get('/cidades/{id}', [CidadeController::class, 'show'])
    ->whereNumber('id')
    ->name('cidades.show');

// Página para endereços desconhecidos
Route::fallback(function () {
    abort(404);
})->name('fallback');