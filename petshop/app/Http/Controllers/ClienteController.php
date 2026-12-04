<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Services;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Agendamentos;

class ClienteController extends Controller
{
    public function cadastro(Request $request)
    {
        $dados = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:client,email'],
            'telefone' => ['required', 'string', 'max:11'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Informe seu nome.',
            'email.required' => 'Informe seu email.',
            'email.email' => 'Digite um email válido.',
            'email.unique' => 'Este email já está cadastrado.',
            'telefone.required' => 'Informe seu telefone.',
            'password.required' => 'Informe uma senha.',
            'password.min' => 'A senha deve ter pelo menos 8 caracteres.',
            'password.confirmed' => 'As senhas não são iguais.',
        ]);

        Client::create([
            'name' => $dados['name'],
            'email' => $dados['email'],
            'cellphone' => $dados['telefone'],
            'password' => Hash::make($dados['password']),
        ]);

        return redirect()->route('login')
            ->with('sucesso', 'Cadastro realizado com sucesso! Entre com sua conta de cliente.');
    }

    public function login(Request $request)
    {
        $request->validateWithBag('clienteLogin', [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Informe seu email.',
            'email.email' => 'Digite um email válido.',
            'password.required' => 'Informe sua senha.',
        ]);

        $cliente = Client::where('email', $request->input('email'))->first();

        if (!$cliente || !Hash::check($request->input('password'), $cliente->password)) {
            return back()
                ->withErrors(['credentials' => 'Email ou senha de cliente incorretos.'], 'clienteLogin')
                ->withInput(['tipo_conta' => 'cliente']);
        }

        $request->session()->regenerate();

        $request->session()->put([
            'auth_tipo' => 'cliente',
            'cliente_id' => $cliente->id,
            'cliente_nome' => $cliente->name,
            'cliente_email' => $cliente->email,
        ]);

        return redirect()->route('cliente.index');
    }

    public function index()
    {
        $agendamentos = Agendamentos::with([
            'pet',
            'service'
        ])
        ->where('client_id', session('cliente_id'))
        ->orderByDesc('start_time')
        ->get();
        $pets = Client::find(session('cliente_id'))->pets()->where('is_deleted', false)->get();
        return view('cliente.index', compact('pets', 'agendamentos'));
    }

    public function agendar()
    {
        $pets = Client::find(session('cliente_id'))->pets()->where('is_deleted', false)->get();
        $servicos = Services::where('is_deleted', false)->get();
        return view('cliente.agendar', compact('pets', 'servicos'));
    }

    public function mostrar_agendamentos()
    {
        $clienteId = session('cliente_id');

        if (!$clienteId || session('auth_tipo') !== 'cliente') {
            return redirect()->route('login');
        }

        $agendamentos = Agendamentos::with([
            'pet',
            'service'
        ])
        ->where('client_id', $clienteId)
        ->orderByDesc('start_time')
        ->get();

        return view('cliente.agendamentos', compact('agendamentos'));
    }

    public function detalhes_agendamento(Agendamentos $agendamento)
    {
        $clienteId = session('cliente_id');

        if (!$clienteId || session('auth_tipo') !== 'cliente') {
            return redirect()->route('login');
        }

        // Verifica se o agendamento pertence ao cliente
        if ($agendamento->client_id != $clienteId) {
            abort(404);
        }

        // Carrega os relacionamentos
        $agendamento->load([
            'pet',
            'service'
        ]);

        return view('cliente.agendamento-detalhes', compact('agendamento'));
    }
}   