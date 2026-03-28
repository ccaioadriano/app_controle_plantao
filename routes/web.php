<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegistroController;
use App\Http\Controllers\CalendarioController;
use App\Http\Controllers\EscalaController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('calendario'));

// Autenticação
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/registro', [RegistroController::class, 'showRegistrationForm'])->name('registro');
    Route::post('/registro', [RegistroController::class, 'registrar']);
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// Rotas protegidas
Route::middleware('auth')->group(function () {
    // Calendário
    Route::get('/calendario', [CalendarioController::class, 'index'])->name('calendario');
    Route::post('/calendario/dia', [CalendarioController::class, 'diaDetalhe'])->name('calendario.dia');
    Route::post('/calendario/checar-conflitos', [CalendarioController::class, 'checarConflitos'])->name('calendario.checar-conflitos');
    Route::post('/calendario/mover', [CalendarioController::class, 'moverPlantao'])->name('calendario.mover');

    // Escalas
    Route::get('/escalas', [EscalaController::class, 'index'])->name('escalas');
    Route::get('/escalas/criar', [EscalaController::class, 'create'])->name('escalas.criar');
    Route::post('/escalas', [EscalaController::class, 'store'])->name('escalas.salvar');
    Route::get('/escalas/{escala}/editar', [EscalaController::class, 'edit'])->name('escalas.editar');
    Route::put('/escalas/{escala}', [EscalaController::class, 'update'])->name('escalas.atualizar');
    Route::delete('/escalas/{escala}', [EscalaController::class, 'destroy'])->name('escalas.deletar');
});
