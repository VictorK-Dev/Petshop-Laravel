<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ClienteController extends Controller
{
    public function index()
    {
        return view('cliente/index');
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

    /**
     * Cadastro público de clientes.
     */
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

    /**
     * Login de clientes usando sessão própria do PetSpace.
     */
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
}
