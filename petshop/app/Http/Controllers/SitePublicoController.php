<?php

namespace App\Http\Controllers;

class SitePublicoController extends Controller
{
    public function index()
    {
        return view('index');
    }

    public function produtos()
    {
        return view('produtos');
    }

    public function servicos()
    {
        return view('servicos');
    }

    public function sobre()
    {
        return view('sobre');
    }

    public function preview()
    {
        return view ('preview');
    }
}

