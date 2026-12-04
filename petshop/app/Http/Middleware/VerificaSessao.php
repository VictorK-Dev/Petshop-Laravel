<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificaSessao
{
    public function handle(Request $request, Closure $next, string $tipo): Response
    {

        if ($tipo === 'client' && !session()->has('cliente_id')) {
            return redirect()->route('login')->with('error', 'Faça login como cliente para acessar.');
        }

        if ($tipo === 'employee' && !session()->has('funcionario_id')) {
            return redirect()->route('login')->with('error', 'Faça login como funcionário para acessar.');
        }

        return $next($request);
    }
}

