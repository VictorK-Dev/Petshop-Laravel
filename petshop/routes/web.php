
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SitePublicoController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\AdminController;

/*
===================================================================================
ROTAS DAS VIEWS
================================================================================
*/

Route::get('/preview', [SitePublicoController::class, 'preview'])->name('preview');
//[SITE PÚBLICO - TELA INICIAL]
Route::get('/', [SitePublicoController::class, 'index'])->name('index');
Route::get('/produtos', [SitePublicoController::class, 'produtos'])->name('produtos');
Route::get('/servicos', [SitePublicoController::class, 'servicos'])->name('servicos');
Route::get('/sobre', [SitePublicoController::class, 'sobre'])->name('sobre');
//[SITE PÚBLICO - LOGIN]
Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::get('/recuperar', [LoginController::class, 'recuperar'])->name('recuperar');

//[AREA DO CLIENTE]
Route::prefix('cliente')->name('cliente.')->group(function () {
    Route::get('/', [ClienteController::class, 'index'])->name('index');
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

//[AREA DO ADMIN]
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');

    //[AREA DO ADMIN - AGENDAMENTOS]
    Route::prefix('agendamentos')->name('agendamentos.')->group(function () {
        Route::get('/detalhes', [AdminController::class, 'agendamento_detalhes'])->name('detalhes');
        Route::get('/', [AdminController::class, 'agendamentos'])->name('index');
    });

    //[AREA DO ADMIN - ANIMAIS]
    Route::prefix('animais')->name('animais.')->group(function () {
        Route::get('/detalhes', [AdminController::class, 'animal_detalhes'])->name('detalhes');
        Route::get('/', [AdminController::class, 'animais'])->name('index');
    });

    //[AREA DO ADMIN - CLIENTES]
    Route::prefix('clientes')->name('clientes.')->group(function () {
        Route::get('/detalhes', [AdminController::class, 'clientes_detalhes'])->name('detalhes');
        Route::get('/', [AdminController::class, 'clientes'])->name('index');
    });

    //[AREA DO ADMIN - SERVICOS]
    Route::prefix('servicos')->name('servicos.')->group(function () {
        Route::get('/detalhes', [AdminController::class, 'servicos_detalhes'])->name('detalhes');
        Route::get('/novo', [AdminController::class, 'servicos_novo'])->name('novo');
        Route::get('/editar', [AdminController::class, 'servicos_editar'])->name('editar');
        Route::get('/', [AdminController::class, 'servicos'])->name('index');
    });
});



/*
===================================================================================
ROTAS DE FUNCIONALIDADES
================================================================================
*/
// Página de cadastro compartilhada
Route::get('/cadastro', function () {
    return view('auth.cadastro');
})->name('cadastro');

// Cadastro de cliente
Route::post('/cadastro/cliente', [ClienteController::class, 'cadastro'])
    ->name('cliente.cadastro.processar');

// Cadastro de funcionário
Route::post('/cadastro/funcionario', [AdminController::class, 'cadastro'])
    ->name('funcionario.cadastro.processar');


Route::post('/cliente/login', [ClienteController::class, 'login'])
    ->name('cliente.login.processar');

// Login de funcionário
Route::post('/funcionario/login', [AdminController::class, 'login'])
    ->name('funcionario.login.processar');
