<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Employee;
use App\Models\Client;
use App\Models\Pet;
use App\Models\Services;
use App\Models\Agendamentos;

class AdminController extends Controller
{
    public function index()
    {
        $servicosCount = Services::where('is_deleted', false)->count();
        $clientesCount = Client::count();
        $animaisCount = Pet::where('is_deleted', false)->count();

        $agendamentosHojeCount = Agendamentos::whereDate('start_time', today())
            ->whereNotIn('status', ['cancelado', 'nao_compareceu'])
            ->count();

        $proximosQuery = Agendamentos::with(['client', 'pet', 'service'])
            ->where('start_time', '>=', now())
            ->whereNotIn('status', ['cancelado', 'nao_compareceu', 'concluido']);

        $proximosAgendamentosCount = (clone $proximosQuery)->count();

        $proximosAgendamentos = $proximosQuery
            ->orderBy('start_time')
            ->take(5)
            ->get();

        return view('admin.index', compact(
            'clientesCount',
            'animaisCount',
            'servicosCount',
            'agendamentosHojeCount',
            'proximosAgendamentosCount',
            'proximosAgendamentos'
        ));
    }

    public function cadastro(Request $request)
    {
        $dados = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:employee,email'],
            'telefone' => ['required', 'string', 'max:11'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'codigo_funcionario' => ['required', 'string'],
        ], [
            'name.required' => 'Informe seu nome.',
            'email.required' => 'Informe seu email.',
            'email.email' => 'Digite um email válido.',
            'email.unique' => 'Este email já está cadastrado.',
            'telefone.required' => 'Informe seu telefone.',
            'password.required' => 'Informe uma senha.',
            'password.min' => 'A senha deve ter pelo menos 8 caracteres.',
            'password.confirmed' => 'As senhas não são iguais.',
            'codigo_funcionario.required' => 'Informe o código de convite de funcionário.',
        ]);

        $codigoConfigurado = config('petspace.employee_registration_code');

        if (!$codigoConfigurado || !hash_equals((string) $codigoConfigurado, (string) $dados['codigo_funcionario'])) {
            return back()
                ->withErrors(['codigo_funcionario' => 'Código de convite inválido ou não configurado.'])
                ->withInput($request->except(['password', 'password_confirmation', 'codigo_funcionario']));
        }

        Employee::create([
            'name' => $dados['name'],
            'email' => $dados['email'],
            'cellphone' => $dados['telefone'],
            'password' => Hash::make($dados['password']),
        ]);

        return redirect()->route('login')
            ->with('sucesso', 'Cadastro de funcionário realizado. Entre pela aba Funcionário.');
    }

    public function login(Request $request)
    {
        $request->validateWithBag('funcionarioLogin', [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Informe seu email.',
            'email.email' => 'Digite um email válido.',
            'password.required' => 'Informe sua senha.',
        ]);

        $employee = Employee::where('email', $request->input('email'))->first();

        if (!$employee || !Hash::check($request->input('password'), $employee->password)) {
            return back()
                ->withErrors(['credentials' => 'Email ou senha de funcionário incorretos.'], 'funcionarioLogin')
                ->withInput(['tipo_conta' => 'funcionario']);
        }

        $request->session()->regenerate();

        $request->session()->put([
            'auth_tipo' => 'funcionario',
            'funcionario_id' => $employee->id,
            'funcionario_nome' => $employee->name,
            'funcionario_email' => $employee->email,
        ]);

        return redirect()->route('admin.index');
    }

    public function ListarAgendamentos()
    {
        $agendamentos = Agendamentos::with(['client', 'pet', 'service'])
            ->orderByDesc('start_time')
            ->get();

        return view('admin.agendamentos', compact('agendamentos'));
    }

    public function DetalhesAgendamento(Agendamentos $agendamento)
    {
        $agendamento->load(['client', 'pet', 'service']);

        return view('admin.agendamento-detalhes', compact('agendamento'));
    }

    public function AtualizarStatusAgendamento(Request $request, Agendamentos $agendamento)
    {
        $dados = $request->validate([
            'status' => [
                'required',
                'string',
                'in:agendado,em_atendimento,concluido,cancelado,nao_compareceu',
            ],
        ]);

        $agendamento->update([
            'status' => $dados['status'],
            'is_completed' => $dados['status'] === 'concluido',
        ]);

        return redirect()
            ->route('admin.agendamentos.detalhes', $agendamento)
            ->with('sucesso', 'Status do agendamento atualizado com sucesso!');
    }

    public function ListarClientes()
    {
        $clientes = Client::all();

        return view('admin/clientes', compact('clientes'));
    }

    public function DetalhesCliente(Client $cliente)
    {
        $cliente->load([
            'pets' => function ($query) {
                $query->where('is_deleted', false)->orderBy('name');
            },
            'agendamentos' => function ($query) {
                $query->with(['pet', 'service'])->orderByDesc('start_time');
            },
        ]);

        return view('admin/cliente-detalhes', compact('cliente'));
    }

    public function ListarAnimais()
    {
        $pets = Pet::where('is_deleted', false)->with('client')->get();

        return view('admin/animais', compact('pets'));
    }

    public function DetalhesPet(Pet $pet)
    {
        $pet->load([
            'client',
            'agendamentos' => function ($query) {
                $query->with(['client', 'service'])->orderByDesc('start_time');
            },
        ]);

        return view('admin/animal-detalhes', compact('pet'));
    }
}
