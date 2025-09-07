<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ------------------------
// Painel inicial de usuários
// ------------------------
Route::get('/usuarios/painel', function () {
    return view('usuarios.panel'); // Blade com "Cadastrar / Listar"
})->name('usuarios.panel');

// ------------------------
// Lista de usuários
// ------------------------
Route::get('/usuarios/lista', [UserController::class, 'index'])->name('usuarios.index');

// ------------------------
// Rotas REST do UserController (exceto index, que já criamos acima)
// ------------------------
Route::resource('usuarios', UserController::class)->except(['index']);

// ------------------------
// Rota inicial opcional (home)
// ------------------------
Route::get('/', function () {
    return redirect()->route('usuarios.panel');
});

