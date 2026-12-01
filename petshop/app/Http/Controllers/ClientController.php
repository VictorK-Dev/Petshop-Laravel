<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use Illuminate\Support\Facades\Hash;

class ClientController extends Controller
{
    // CADASTRO
    public function cadastro(Request $request)
    {
        // Verifica campos vazios
        if (
            empty($request->name) ||
            empty($request->email) ||
            empty($request->password) ||
            empty($request->password_confirmation)
        ) {
            return response()->json([
                'codigo' => 1,
                'mensagem' => 'Preencha todos os campos.'
            ]);
        }

        // Verifica se o email é válido
        if (!filter_var($request->email, FILTER_VALIDATE_EMAIL)) {
            return response()->json([
                'codigo' => 2,
                'mensagem' => 'Email inválido.'
            ]);
        }

        // Verifica se as senhas são iguais
        if ($request->password !== $request->password_confirmation) {
            return response()->json([
                'codigo' => 3,
                'mensagem' => 'As senhas não são iguais.'
            ]);
        }

        // Verifica se o email já está cadastrado
        if (Client::where('email', $request->email)->exists()) {
            return response()->json([
                'codigo' => 4,
                'mensagem' => 'Este email já está cadastrado.'
            ]);
        }

        // Verifica tamanho mínimo da senha
        if (strlen($request->password) < 8) {
            return response()->json([
                'codigo' => 5,
                'mensagem' => 'A senha deve ter pelo menos 8 caracteres.'
            ]);
        }

        // Realiza o cadastro do cliente
        $cliente = Client::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        return response()->json([
            'codigo' => 6,
            'mensagem' => 'Cadastro realizado com sucesso!',
            'cliente' => [
                'id' => $cliente->id,
                'nome' => $cliente->name,
                'email' => $cliente->email
            ]
        ]);
    }


    // LOGIN
    public function login(Request $request)
    {
        // Verifica campos vazios
        if (
            empty($request->email) ||
            empty($request->password)
        ) {
            return response()->json([
                'codigo' => 10,
                'mensagem' => 'Preencha o email e a senha.'
            ]);
        }

        // Verifica se o email é válido
        if (!filter_var($request->email, FILTER_VALIDATE_EMAIL)) {
            return response()->json([
                'codigo' => 11,
                'mensagem' => 'Email inválido.'
            ]);
        }

        // Procura o cliente pelo email
        $cliente = Client::where('email', $request->email)->first();

        if (!$cliente) {
            return response()->json([
                'codigo' => 12,
                'mensagem' => 'Cliente não encontrado.'
            ]);
        }

        // Verifica a senha
        if (!Hash::check($request->password, $cliente->password)) {
            return response()->json([
                'codigo' => 13,
                'mensagem' => 'Senha incorreta.'
            ]);
        }

        // Login realizado
        return response()->json([
            'codigo' => 14,
            'mensagem' => 'Login realizado com sucesso!',
            'cliente' => [
                'id' => $cliente->id,
                'nome' => $cliente->name,
                'email' => $cliente->email
            ]
        ]);
    }
}
