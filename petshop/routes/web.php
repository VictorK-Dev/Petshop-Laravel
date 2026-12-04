
<?php

use App\Http\Controllers\AuthController;
use App\Http\Middleware\VerificaSessao;
use App\Http\Controllers\AgendamentosController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\ServicesController;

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
Route::prefix('cliente')->name('cliente.')->middleware(VerificaSessao::class . ':client')->group(function () {

    //[LOGOUT GERAL - CLIENTE]
    Route::post('/logout', [AuthController::class, 'logout'])->defaults('tipo', 'client')->name('logout');

    Route::get('/',[ClienteController::class, 'index'])->name('index');
    //[AREA DO CLIENTE - AGENDAMENTOS]
    Route::prefix('agendamentos')->name('agendamentos.')->group(function () {
        Route::get('/detalhes/{agendamento}', [ClienteController::class, 'detalhes_agendamento'])->whereNumber('agendamento')->name('detalhes');
        Route::get('/', [ClienteController::class, 'mostrar_agendamentos'])->name('index');
        Route::get('/agendar', [ClienteController::class, 'agendar'])->name('agendar');
        Route::post('/agendar', [AgendamentosController::class, 'store'])->name('store');
        Route::get('/reagendar', function () {return view('cliente/reagendar');})->name('reagendar');
    });
    //[AREA DO CLIENTE - PETS]
    Route::prefix('pets')->name('pets.')->group(function () {
        Route::get('/detalhes/{pet}', [PetController::class, 'show'])->whereNumber('pet')->name('detalhes');
        Route::get('/editar/{pet}', [PetController::class, 'editar'])->whereNumber('pet')->name('editar');
        Route::put('/editar/{pet}', [PetController::class, 'update'])->whereNumber('pet')->name('update');
        Route::delete('/{pet}', [PetController::class, 'destroy'])->whereNumber('pet')->name('destroy');

        Route::get('/detalhes', function () {return view('cliente/pet-detalhes');})->name('detalhes');
        Route::get('/editar', function () {return view('cliente/pet-editar');})->name('editar');
        Route::get('/novo', function () {return view('cliente/pet-novo');})->name('novo');
        Route::get('/', function () {return view('cliente/pets');})->name('index');
        Route::resource('/', PetController::class)->only(['index', 'store', 'show', 'update', 'destroy']);


    });
});
/*
===================================================================================
ROTAS DO FUNCIONARIO/ADMIN
================================================================================
*/
Route::prefix('admin')->name('admin.')->middleware(VerificaSessao::class . ':employee')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');

    Route::post('/logout', [AuthController::class, 'logout'])->defaults('tipo', 'admin')->name('logout');

    //[AGENDAMENTOS]
    Route::prefix('agendamentos')->name('agendamentos.')->group(function () {
        Route::get('/', [AdminController::class, 'ListarAgendamentos'])->name('index');
        Route::get('/detalhes/{agendamento}', [AdminController::class, 'DetalhesAgendamento'])
            ->whereNumber('agendamento')
            ->name('detalhes');
        Route::patch('/{agendamento}/status', [AdminController::class, 'AtualizarStatusAgendamento'])
            ->whereNumber('agendamento')
            ->name('status');
    });

    //[ANIMAIS]
    Route::prefix('animais')->name('animais.')->group(function () {
        Route::get('/{pet}', [AdminController::class, 'DetalhesPet'])->whereNumber('pet')->name('detalhes');
        Route::get('/', [AdminController::class, 'ListarAnimais'])->name('index');
    });

    //[CLIENTES]
    Route::prefix('clientes')->name('clientes.')->group(function () {
        Route::get('/{cliente}', [AdminController::class, 'DetalhesCliente'])->whereNumber('cliente')->name('detalhes');
        Route::get('/', [AdminController::class, 'ListarClientes'])->name('index');
    });

    //[SERVICOS]
    Route::prefix('servicos')->name('servicos.')->group(function () {
        Route::get('/novo', function () {return view('admin/servicos/novo');})->name('novo');
        Route::post('/novo', [ServicesController::class, 'store'])->name('store');
        Route::get('/', [ServicesController::class, 'index'])->name('index');
        Route::get('/detalhes/{service}', [ServicesController::class, 'show'])->whereNumber('service')->name('detalhes');
        Route::get('/editar/{service}', [ServicesController::class, 'editar'])->whereNumber('service')->name('editar');
        Route::put('/editar/{service}', [ServicesController::class, 'update'])->whereNumber('service')->name('update');
        Route::delete('/{service}', [ServicesController::class, 'destroy'])->whereNumber('service')->name('destroy');
    });
});
