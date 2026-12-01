<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\ServicesController;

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

    /**
     * Cadastro de funcionário protegido por código de convite.
     * Configure EMPLOYEE_REGISTRATION_CODE no arquivo .env.
     */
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

    /**
     * Login de funcionário usando sessão própria do PetSpace.
     */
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

    public function excluirServico($id)
    {
        $serviceController = new ServicesController();
        return $serviceController->excluir($id);
    }
}
