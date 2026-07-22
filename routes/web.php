<?php

use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MainController::class, 'index'])->name('index');

Route::prefix('exercicios')->group(function () {
    Route::post('/gerar', [MainController::class, 'gerarExercicios'])->name('exercicios.gerarExercicios');
    Route::get('/imprimir', [MainController::class, 'imprimirExercicios'])->name('exercicios.imprimirExercicios');
    Route::post('/exportar', [MainController::class, 'exportarExercicios'])->name('exercicios.exportar');
});
