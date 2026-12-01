<?php

namespace App\Http\Controllers;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin/index');
    }

    public function agendamento_detalhes()
    {
        return view('admin/agendamento-detalhes');
    }

    public function agendamentos()
    {
        return view('admin/agendamentos');
    }

    public function animais()
    {
        return view('admin/animais');
    }

    public function animal_detalhes()
    {
        return view('admin/animal-detalhes');
    }

    public function clientes()
    {
        return view('admin/clientes');
    }

    public function clientes_detalhes()
    {
        return view('admin/cliente-detalhes');
    }

    public function servicos()
    {
        return view('admin/servicos/servicos');
    }

    public function servicos_detalhes()
    {
        return view('admin/servicos/detalhes');
    }

    public function servicos_novo()
    {
        return view('admin/servicos/novo');
    }

    public function servicos_editar()
    {
        return view('admin/servicos/editar');
    }
}
