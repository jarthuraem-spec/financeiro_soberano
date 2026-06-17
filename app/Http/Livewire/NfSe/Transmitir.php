<?php

namespace App\Http\Livewire\NfSe;

use App\Models\NfSe;
use App\Services\NfSe\NfSeServiceFactory;
use Livewire\Component;

class Transmitir extends Component
{
    public ?int $nfseId = null;
    public ?NfSe $nfse = null;
    public bool $transmitindo = false;
    public bool $cancelando = false;
    public string $motivoCancelamento = '';

    protected $listeners = ['abrirTransmissao' => 'abrir', 'abrirCancelamento' => 'abrirCancel'];

    public function abrir(int $id): void
    {
        $this->nfse  = NfSe::doTime()->with('estabelecimento')->findOrFail($id);
        $this->nfseId = $id;
        $this->cancelando = false;
        $this->motivoCancelamento = '';
    }

    public function fechar(): void
    {
        $this->nfseId = null;
        $this->nfse   = null;
        $this->cancelando = false;
    }

    public function abrirCancel(int $id): void
    {
        $this->abrir($id);
        $this->cancelando = true;
    }

    public function transmitir(): void
    {
        $this->transmitindo = true;

        try {
            $nfse = $this->nfse->fresh('estabelecimento');
            $est  = $nfse->estabelecimento;

            $nfse->update(['status' => 'ENVIANDO', 'mensagem_retorno' => null]);

            $service  = NfSeServiceFactory::make($est);
            $resultado = $service->enviar($nfse);

            if ($resultado['ok']) {
                $nfse->update([
                    'status'             => 'AUTORIZADA',
                    'numero_nfse'        => $resultado['numero_nfse']        ?? null,
                    'codigo_verificacao' => $resultado['codigo_verificacao'] ?? null,
                    'numero_lote'        => $resultado['numero_lote']        ?? null,
                    'protocolo'          => $resultado['protocolo']          ?? null,
                    'xml_retorno'        => $resultado['xml_retorno']        ?? null,
                    'mensagem_retorno'   => null,
                ]);
                session()->flash('sucesso', 'NFS-e ' . $resultado['numero_nfse'] . ' autorizada com sucesso!');
            } else {
                $nfse->update([
                    'status'           => 'ERRO',
                    'xml_retorno'      => $resultado['xml_retorno'] ?? null,
                    'mensagem_retorno' => $resultado['mensagem'],
                ]);
                session()->flash('erro', 'Erro na transmissão: ' . $resultado['mensagem']);
            }
        } catch (\Throwable $e) {
            $this->nfse->update(['status' => 'ERRO', 'mensagem_retorno' => $e->getMessage()]);
            session()->flash('erro', 'Erro: ' . $e->getMessage());
        }

        $this->transmitindo = false;
        $this->fechar();
        $this->emitUp('nfseEnviada');
    }

    public function cancelarNfSe(): void
    {
        if (!$this->motivoCancelamento) {
            $this->addError('motivoCancelamento', 'Informe o motivo do cancelamento.');
            return;
        }

        try {
            $nfse    = $this->nfse->fresh('estabelecimento');
            $service = NfSeServiceFactory::make($nfse->estabelecimento);
            $result  = $service->cancelar($nfse, $this->motivoCancelamento);

            if ($result['ok']) {
                $nfse->update([
                    'status'              => 'CANCELADA',
                    'motivo_cancelamento' => $this->motivoCancelamento,
                    'xml_retorno'         => $result['xml_retorno'] ?? $nfse->xml_retorno,
                ]);
                session()->flash('sucesso', 'NFS-e cancelada com sucesso.');
            } else {
                session()->flash('erro', 'Erro ao cancelar: ' . $result['mensagem']);
            }
        } catch (\Throwable $e) {
            session()->flash('erro', 'Erro: ' . $e->getMessage());
        }

        $this->fechar();
        $this->emitUp('nfseEnviada');
    }

    public function render()
    {
        return view('livewire.nf-se.transmitir');
    }
}
