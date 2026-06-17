<?php

namespace App\Http\Controllers;

use App\Models\UploadSped;
use Illuminate\Support\Facades\Storage;

class UploadSpedController extends Controller
{
    public function index()
    {
        return view('upload-sped.index');
    }

    public function download(UploadSped $uploadSped)
    {
        // Garante que o arquivo pertence ao team atual
        abort_if(
            $uploadSped->team_id !== auth()->user()->currentTeam->id,
            403,
            'Acesso negado.'
        );

        abort_unless(
            Storage::exists($uploadSped->caminho_arquivo),
            404,
            'Arquivo não encontrado no servidor.'
        );

        return Storage::download(
            $uploadSped->caminho_arquivo,
            $uploadSped->nome_arquivo_original
        );
    }
}
