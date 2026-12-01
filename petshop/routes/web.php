
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SitePublicoController;
use App\Http\Controllers\LoginController;

Route::get('/', [SitePublicoController::class, 'index'])->name('index');
Route::get('/produtos', [SitePublicoController::class, 'produtos'])->name('produtos');
Route::get('/servicos', [SitePublicoController::class, 'servicos'])->name('servicos');
Route::get('/sobre', [SitePublicoController::class, 'sobre'])->name('sobre');

Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::get('/cadastro', [LoginController::class, 'cadastro'])->name('cadastro');
Route::get('/recuperar', [LoginController::class, 'recuperar'])->name('recuperar');
