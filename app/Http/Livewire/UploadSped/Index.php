<?php

namespace App\Http\Livewire\UploadSped;

use App\Models\UploadSped;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class Index extends Component
{
    public string $tipo = '';
    public string $status = '';
    public string $estabelecimentoFiltro = '';
    public ?int $confirmandoExclusao = null;

    protected $listeners = ['arquivoEnviado' => '$refresh'];

    public function confirmarExclusao(int $id): void
    {
        $this->confirmandoExclusao = $id;
    }

    public function cancelarExclusao(): void
    {
        $this->confirmandoExclusao = null;
    }

    public function excluir(): void
    {
        $upload = UploadSped::doTime()->findOrFail($this->confirmandoExclusao);

        // Remove arquivo físico
        if (Storage::exists($upload->caminho_arquivo)) {
            Storage::delete($upload->caminho_arquivo);
        }

        $upload->delete();
        $this->confirmandoExclusao = null;
        session()->flash('sucesso', 'Upload excluído com sucesso.');
    }

    public function reprocessar(int $id): void
    {
        $upload = UploadSped::doTime()->findOrFail($id);
        $caminho = Storage::path($upload->caminho_arquivo);

        $upload->update(['status' => 'PROCESSANDO', 'mensagem_erro' => null]);

        try {
            $parser = new \App\Services\SpedParserService();
            $dados  = $parser->parse($caminho);

            if (!$dados['ok']) {
                $upload->update([
                    'status'        => 'ERRO',
                    'mensagem_erro' => $dados['mensagem'],
                ]);
                return;
            }

            $upload->update([
                'tipo'           => $dados['tipo'],
                'cnpj_arquivo'   => $dados['cnpj'],
                'nome_empresa'   => $dados['nome_empresa'],
                'periodo_inicio' => $dados['periodo_inicio'],
                'periodo_fim'    => $dados['periodo_fim'],
                'versao_leiaute' => $dados['versao_leiaute'],
                'total_linhas'   => $dados['total_linhas'],
                'cabecalho_json' => $dados['cabecalho'],
                'status'         => 'PROCESSADO',
                'mensagem_erro'  => null,
            ]);
        } catch (\Throwable $e) {
            $upload->update([
                'status'        => 'ERRO',
                'mensagem_erro' => $e->getMessage(),
            ]);
        }
    }

    public function render()
    {
        $uploads = UploadSped::doTime()
            ->with('estabelecimento')
            ->when($this->tipo,   fn($q) => $q->where('tipo', $this->tipo))
            ->when($this->status, fn($q) => $q->where('status', $this->status))
            ->when($this->estabelecimentoFiltro, fn($q) => $q->where('estabelecimento_id', $this->estabelecimentoFiltro))
            ->orderByDesc('created_at')
            ->get();

        $estabelecimentos = \App\Models\Estabelecimento::doTime()->ativos()->orderBy('razao_social')->get(['id','razao_social','nome_fantasia']);

        return view('livewire.upload-sped.index', compact('uploads', 'estabelecimentos'));
    }
}
