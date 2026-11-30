
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SitePublicoController;

Route::get('/', [SitePublicoController::class, 'index'])->name('index');
Route::get('/produtos', [SitePublicoController::class, 'produtos'])->name('produtos');
Route::get('/servicos', [SitePublicoController::class, 'servicos'])->name('servicos');
Route::get('/sobre', [SitePublicoController::class, 'sobre'])->name('sobre');
