<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function logout(Request $request,string $tipo)
    {
        if ($tipo === 'client') {
            session()->forget('cliente_id');
        }else if ($tipo === 'admin') {
            session()->forget('funcionario_id');
        }else{
            abort(403);
        }

        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Logout realizado com sucesso!');
    }
}

