<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUploadsSpedTable extends Migration
{
    public function up()
    {
        Schema::create('uploads_sped', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->onDelete('cascade');
            $table->foreignId('estabelecimento_id')->nullable()->constrained('estabelecimentos')->onDelete('set null');

            // Tipo de arquivo
            $table->enum('tipo', [
                'MANAD',          // Folha de pagamento (MTE)
                'ECD',            // Escrituração Contábil Digital
                'ECF',            // Escrituração Contábil Fiscal
                'EFD_ICMS_IPI',   // EFD ICMS/IPI
                'EFD_PIS_COFINS', // EFD Contribuições (PIS/COFINS)
                'EFD_REINF',      // Retenções e Informações da Previdência
                'ESOCIAL',        // eSocial
                'OUTRO',
            ])->default('MANAD');

            // Arquivo
            $table->string('nome_arquivo_original');
            $table->string('caminho_arquivo');        // storage path
            $table->unsignedBigInteger('tamanho_bytes')->default(0);
            $table->string('hash_md5', 32)->nullable();
            $table->string('extensao', 10)->nullable();

            // Dados extraídos do cabeçalho
            $table->string('cnpj_arquivo', 18)->nullable();
            $table->string('nome_empresa')->nullable();
            $table->date('periodo_inicio')->nullable();
            $table->date('periodo_fim')->nullable();
            $table->string('versao_leiaute', 20)->nullable();
            $table->unsignedInteger('total_linhas')->default(0);
            $table->json('cabecalho_json')->nullable(); // campos brutos do registro 0000

            // Status de processamento
            $table->enum('status', ['AGUARDANDO', 'PROCESSANDO', 'PROCESSADO', 'ERRO'])->default('AGUARDANDO');
            $table->text('mensagem_erro')->nullable();
            $table->text('observacoes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['team_id', 'tipo', 'status']);
            $table->index(['team_id', 'estabelecimento_id']);
            $table->index(['team_id', 'periodo_inicio']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('uploads_sped');
    }
}
