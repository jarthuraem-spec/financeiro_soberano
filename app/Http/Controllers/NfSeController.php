<?php

namespace App\Http\Controllers;

use App\Models\NfSe;

class NfSeController extends Controller
{
    public function index()
    {
        return view('nfse.index');
    }

    public function create()
    {
        return view('nfse.create');
    }

    public function edit(NfSe $nfse)
    {
        return view('nfse.edit', compact('nfse'));
    }

    public function xml(NfSe $nfse)
    {
        abort_if($nfse->team_id !== auth()->user()->currentTeam->id, 403);

        $xml = $nfse->xml_retorno ?: $nfse->xml_rps;
        abort_if(!$xml, 404, 'XML não disponível.');

        $nome = 'nfse_' . ($nfse->numero_nfse ?: 'rps' . $nfse->numero_rps) . '.xml';
        return response($xml, 200, [
            'Content-Type'        => 'application/xml; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"{$nome}\"",
        ]);
    }
}
