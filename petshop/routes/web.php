
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SitePublicoController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ClienteController;

Route::get('/preview', [SitePublicoController::class, 'preview'])->name('preview');
//[SITE PÚBLICO - TELA INICIAL]
Route::get('/', [SitePublicoController::class, 'index'])->name('index');
Route::get('/produtos', [SitePublicoController::class, 'produtos'])->name('produtos');
Route::get('/servicos', [SitePublicoController::class, 'servicos'])->name('servicos');
Route::get('/sobre', [SitePublicoController::class, 'sobre'])->name('sobre');
//[SITE PÚBLICO - LOGIN]
Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::get('/cadastro', [LoginController::class, 'cadastro'])->name('cadastro');
Route::get('/recuperar', [LoginController::class, 'recuperar'])->name('recuperar');

//[AREA DO CLIENTE]
Route::prefix('cliente')->name('cliente.')->group(function () {
    Route::get('/', [ClienteController::class, 'index'])->name('index');
    Route::get('/perfil', [ClienteController::class, 'perfil'])->name('perfil');
    //[AREA DO CLIENTE - AGENDAMENTOS]
    Route::prefix('agendamentos')->name('agendamentos.')->group(function () {
        Route::get('/detalhes', [ClienteController::class, 'agendamento_detalhes'])->name('detalhes');
        Route::get('/', [ClienteController::class, 'agendamentos'])->name('index');
        Route::get('/agendar', [ClienteController::class, 'agendar'])->name('agendar');
        Route::get('/reagendar', [ClienteController::class, 'reagendar'])->name('reagendar');
    });
    //[AREA DO CLIENTE - PETS]
    Route::prefix('pets')->name('pets.')->group(function () {
        Route::get('/detalhes', [ClienteController::class, 'pet_detalhes'])->name('detalhes');
        Route::get('/editar', [ClienteController::class, 'pet_editar'])->name('editar');
        Route::get('/novo', [ClienteController::class, 'pet_novo'])->name('novo');
        Route::get('/', [ClienteController::class, 'pets'])->name('index');
    });
});


