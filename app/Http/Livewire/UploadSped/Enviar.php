<?php

namespace App\Http\Livewire\UploadSped;

use App\Models\Estabelecimento;
use App\Models\UploadSped;
use App\Services\SpedParserService;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class Enviar extends Component
{
    use WithFileUploads;

    public $arquivo = null;
    public string $tipo = 'MANAD';
    public ?int $estabelecimento_id = null;
    public string $observacoes = '';

    // Resultado do preview (após upload temporário)
    public ?array $preview = null;
    public bool $enviando = false;

    protected function rules(): array
    {
        return [
            'arquivo'           => 'required|file|max:102400|mimes:txt,zip,gz,sped',
            'tipo'              => 'required|in:MANAD,ECD,ECF,EFD_ICMS_IPI,EFD_PIS_COFINS,EFD_REINF,ESOCIAL,OUTRO',
            'estabelecimento_id'=> 'nullable|exists:estabelecimentos,id',
            'observacoes'       => 'nullable|max:1000',
        ];
    }

    protected $validationAttributes = [
        'arquivo' => 'arquivo SPED/MANAD',
    ];

    public function updatedArquivo(): void
    {
        // Valida apenas o arquivo antes de fazer preview
        $this->validateOnly('arquivo');
        $this->preview = null;

        if (!$this->arquivo) return;

        // Salva temporariamente e lê o cabeçalho para preview
        $tmpPath = $this->arquivo->getRealPath();

        // Se for ZIP, descompacta na memória para leitura prévia
        if (strtolower($this->arquivo->getClientOriginalExtension()) === 'zip') {
            $this->preview = ['tipo_detectado' => null, 'aviso' => 'Arquivo ZIP: cabeçalho será lido após envio.'];
            return;
        }

        $parser = new SpedParserService();
        $dados  = $parser->parse($tmpPath);

        if ($dados['ok']) {
            // Auto-preenche o tipo
            $this->tipo = $dados['tipo'];
        }

        $this->preview = $dados;
    }

    public function enviar(): void
    {
        $this->validate();
        $this->enviando = true;

        $teamId    = auth()->user()->currentTeam->id;
        $nomeOrig  = $this->arquivo->getClientOriginalName();
        $ext       = strtolower($this->arquivo->getClientOriginalExtension());
        $tamanho   = $this->arquivo->getSize();
        $hash      = md5_file($this->arquivo->getRealPath());

        // Armazena em storage/app/sped/{team_id}/
        $pasta   = "sped/{$teamId}";
        $caminho = $this->arquivo->storeAs($pasta, date('Ymd_His_') . $nomeOrig);

        // Cria registro
        $upload = UploadSped::create([
            'team_id'               => $teamId,
            'estabelecimento_id'    => $this->estabelecimento_id ?: null,
            'tipo'                  => $this->tipo,
            'nome_arquivo_original' => $nomeOrig,
            'caminho_arquivo'       => $caminho,
            'tamanho_bytes'         => $tamanho,
            'hash_md5'              => $hash,
            'extensao'              => $ext,
            'status'                => 'PROCESSANDO',
            'observacoes'           => $this->observacoes ?: null,
        ]);

        // Parse somente se não for ZIP (ZIP precisaria descompactar)
        if ($ext !== 'zip' && $ext !== 'gz') {
            try {
                $parser = new SpedParserService();
                $dados  = $parser->parse(Storage::path($caminho));

                if ($dados['ok']) {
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
                    ]);
                } else {
                    $upload->update([
                        'status'        => 'ERRO',
                        'mensagem_erro' => $dados['mensagem'],
                    ]);
                }
            } catch (\Throwable $e) {
                $upload->update([
                    'status'        => 'ERRO',
                    'mensagem_erro' => $e->getMessage(),
                ]);
            }
        } else {
            $upload->update(['status' => 'PROCESSADO']);
        }

        $this->reset(['arquivo', 'observacoes', 'preview']);
        $this->enviando = false;
        $this->emitUp('arquivoEnviado');
        session()->flash('sucesso', "Arquivo \"{$nomeOrig}\" enviado com sucesso.");
    }

    public function render()
    {
        $estabelecimentos = Estabelecimento::doTime()->ativos()->orderBy('razao_social')->get(['id','razao_social','nome_fantasia']);

        return view('livewire.upload-sped.enviar', [
            'estabelecimentos' => $estabelecimentos,
            'labelTipos'       => UploadSped::$labelTipo,
        ]);
    }
}
