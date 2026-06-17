<?php

namespace App\Http\Controllers;

use App\Models\ContaBancaria;

class ContaBancariaController extends Controller
{
    public function index()
    {
        return view('contas-bancarias.index');
    }

    public function create()
    {
        return view('contas-bancarias.create');
    }

    public function edit(ContaBancaria $conta)
    {
        return view('contas-bancarias.edit', compact('conta'));
    }
}
