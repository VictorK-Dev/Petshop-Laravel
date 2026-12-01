<?php

namespace App\Http\Controllers;

class ClienteController extends Controller
{
    public function index()
    {
        return view('cliente/index');
    }

    public function perfil()
    {
        return view('cliente/perfil');
    }

    public function agendamento_detalhes()
    {
        return view('cliente/agendamento-detalhes');
    }

    public function agendamentos()
    {
        return view('cliente/agendamentos');
    }

    public function agendar()
    {
        return view('cliente/agendar');
    }

    public function reagendar()
    {
        return view('cliente/reagendar');
    }

    public function pet_detalhes()
    {
        return view('cliente/pet-detalhes');
    }

    public function pet_editar()
    {
        return view('cliente/pet-editar');
    }

    public function pet_novo()
    {
        return view('cliente/pet-novo');
    }

    public function pets()
    {
        return view('cliente/pets');
    }
}
