<?php

namespace App\Http\Controllers;

use App\Models\PlanoContas;
use App\Services\PlanoContasSeedService;

class PlanoContasController extends Controller
{
    public function index()
    {
        return view('plano-contas.index');
    }

    public function create()
    {
        return view('plano-contas.create');
    }

    public function edit(PlanoContas $conta)
    {
        return view('plano-contas.edit', compact('conta'));
    }

    public function seed()
    {
        $teamId = auth()->user()->currentTeam->id;

        $jaExiste = PlanoContas::where('team_id', $teamId)->exists();
        if ($jaExiste) {
            return redirect()->route('plano-contas.index')
                ->with('erro', 'O plano de contas já foi importado para esta empresa.');
        }

        (new PlanoContasSeedService())->importar($teamId);

        return redirect()->route('plano-contas.index')
            ->with('sucesso', 'Plano de contas padrão importado com sucesso.');
    }
}
