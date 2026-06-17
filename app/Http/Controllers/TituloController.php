<?php

namespace App\Http\Controllers;

use App\Models\Titulo;

class TituloController extends Controller
{
    public function index()
    {
        return view('titulos.index');
    }

    public function create()
    {
        return view('titulos.create');
    }

    public function edit(Titulo $titulo)
    {
        return view('titulos.edit', compact('titulo'));
    }
}
