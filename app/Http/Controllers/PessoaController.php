<?php

namespace App\Http\Controllers;

use App\Models\Pessoa;

class PessoaController extends Controller
{
    public function index()
    {
        return view('pessoas.index');
    }

    public function create()
    {
        return view('pessoas.create');
    }

    public function edit(Pessoa $pessoa)
    {
        return view('pessoas.edit', compact('pessoa'));
    }
}
