<?php

namespace App\Http\Controllers;

class LoginController extends Controller
{
    public function login()
    {
        return view('auth/login');
    }

    public function cadastro()
    {
        return view('auth/cadastro');
    }

    public function recuperar()
    {
        return view('auth/recuperar');
    }
}
