<?php

use App\Livewire\Auth\Login;
use App\Livewire\Auth\Registro;
use App\Models\Escala;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('calendario'));

// Autenticação
Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/registro', Registro::class)->name('registro');
});

Route::post('/logout', function () {
    Auth::logout();
    session()->invalidate();
    session()->regenerateToken();

    return redirect()->route('login');
})->middleware('auth')->name('logout');

// Rotas protegidas
Route::middleware('auth')->group(function () {
    Route::get('/calendario', fn() => view('pages.calendario'))
        ->name('calendario');

    Route::get('/estatisticas', fn() => view('pages.estatisticas'))
        ->name('estatisticas');

    Route::get('/escalas', fn() => view('pages.escalas'))
        ->name('escalas');

    Route::get('/escalas/criar', fn() => view('pages.escala-form', ['escalaId' => null]))
        ->name('escalas.criar');

    Route::get('/escalas/{escala}/editar', fn(Escala $escala) => view('pages.escala-form', ['escalaId' => $escala->id]))
        ->name('escalas.editar');
});
