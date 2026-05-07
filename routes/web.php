<?php

use App\Http\Controllers\Auth\ClienteLoginController;
use App\Http\Controllers\Cliente\ChamadoController;
use App\Http\Controllers\Cliente\ComentarioController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

// Autenticação
Route::get('/login', [ClienteLoginController::class, 'showLogin'])->name('login');
Route::post('/login', [ClienteLoginController::class, 'login'])->name('login.post');
Route::post('/logout', [ClienteLoginController::class, 'logout'])->name('logout');

// Portal do cliente
Route::middleware(['auth'])->prefix('meus-chamados')->name('cliente.')->group(function () {
    Route::get('/', [ChamadoController::class, 'index'])->name('chamados.index');
    Route::get('/abrir', [ChamadoController::class, 'create'])->name('chamados.create');
    Route::post('/', [ChamadoController::class, 'store'])->name('chamados.store');
    Route::get('/{chamado}', [ChamadoController::class, 'show'])->name('chamados.show');
    Route::post('/{chamado}/comentarios', [ComentarioController::class, 'store'])->name('comentarios.store');
});
