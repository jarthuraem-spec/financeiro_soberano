<?php

namespace App\Http\Controllers;

use App\Models\Estabelecimento;

class EstabelecimentoController extends Controller
{
    public function index()
    {
        return view('estabelecimentos.index');
    }

    public function create()
    {
        return view('estabelecimentos.create');
    }

    public function edit(Estabelecimento $estabelecimento)
    {
        return view('estabelecimentos.edit', compact('estabelecimento'));
    }
}
