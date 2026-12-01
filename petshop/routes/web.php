
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PetController;

/*
===================================================================================
ROTAS DAS VIEWS
================================================================================
*/

Route::get('/preview', function () {return view('preview');})->name('preview');
Route::get('/', function () {return view('index');})->name('index');
Route::get('/produtos', function () {return view('produtos');})->name('produtos');
Route::get('/servicos',function () {return view('servicos');})->name('servicos');
Route::get('/sobre', function() {return view('sobre');})->name('sobre');

/*
===================================================================================
ROTAS DE AUTENTICAÇÃO
================================================================================
*/
Route::get('/cadastro', function () {return view('auth.cadastro');})->name('cadastro');
Route::get('/login', function () {return view('auth.login');})->name('login');
Route::post('/cadastro/cliente', [ClienteController::class, 'cadastro'])->name('cliente.cadastro.processar');
Route::post('/cadastro/funcionario', [AdminController::class, 'cadastro'])->name('funcionario.cadastro.processar');
Route::post('/cliente/login', [ClienteController::class, 'login'])->name('cliente.login.processar');
Route::post('/funcionario/login', [AdminController::class, 'login'])->name('funcionario.login.processar');

/*
===================================================================================
ROTAS DO CLIENTE
================================================================================
*/
Route::prefix('cliente')->name('cliente.')->group(function () {
    Route::get('/', function () {return view('cliente/index');})->name('index');
    //[AREA DO CLIENTE - AGENDAMENTOS]
    Route::prefix('agendamentos')->name('agendamentos.')->group(function () {
        Route::get('/detalhes', function () {return view('cliente/agendamento_detalhes');})->name('detalhes');
        Route::get('/', function () {return view('cliente/agendamentos');})->name('index');
        Route::get('/agendar', function () {return view('cliente/agendar');})->name('agendar');
        Route::get('/reagendar', function () {return view('cliente/reagendar');})->name('reagendar');
    });
    //[AREA DO CLIENTE - PETS]
    Route::prefix('pets')->name('pets.')->group(function () {
        Route::get('/detalhes', function () {return view('cliente/pet-detalhes');})->name('detalhes');
        Route::get('/editar', function () {return view('cliente/pet-editar');})->name('editar');
        Route::get('/novo', function () {return view('cliente/pet-novo');})->name('novo');
        Route::get('/', function () {return view('cliente/pets');})->name('index');
        Route::resource('/', \App\Http\Controllers\PetController::class)->only(['index', 'store', 'show', 'update', 'destroy']);
    });
});
/*
===================================================================================
ROTAS DO FUNCIONARIO/ADMIN
================================================================================
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {return view('admin/index');})->name('index');

    //[AGENDAMENTOS]
    Route::prefix('agendamentos')->name('agendamentos.')->group(function () {
        Route::get('/detalhes', function () {return view('admin/agendamento-detalhes');})->name('detalhes');
        Route::get('/', function () {return view('admin/agendamentos');})->name('index');
    });

    //[ANIMAIS]
    Route::prefix('animais')->name('animais.')->group(function () {
        Route::get('/detalhes', function () {return view('admin/animal-detalhes');})->name('detalhes');
        Route::get('/', function () {return view('admin/animais');})->name('index');
    });

    //[CLIENTES]
    Route::prefix('clientes')->name('clientes.')->group(function () {
        Route::get('/detalhes', function () {return view('admin/cliente-detalhes');})->name('detalhes');
        Route::get('/', function () {return view('admin/clientes');})->name('index');
    });

    //[SERVICOS]
    Route::prefix('servicos')->name('servicos.')->group(function () {
        Route::get('/detalhes', function () {return view('admin/servicos/detalhes');})->name('detalhes');
        Route::get('/novo', function () {return view('admin/servicos/novo');})->name('novo');
        Route::get('/editar', function () {return view('admin/servicos/editar');})->name('editar');
        Route::get('/', function () {return view('admin/servicos/servicos');})->name('index');
    });
});