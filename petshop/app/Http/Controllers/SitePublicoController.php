<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;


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
}

