<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNfseTable extends Migration
{
    public function up()
    {
        Schema::create('nfse', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->onDelete('cascade');
            $table->foreignId('estabelecimento_id')->constrained('estabelecimentos')->onDelete('cascade');
            $table->foreignId('pessoa_id')->nullable()->constrained('pessoas')->onDelete('set null');

            // RPS — Recibo Provisório de Serviços
            $table->unsignedInteger('numero_rps');
            $table->string('serie_rps', 5)->default('1');
            $table->tinyInteger('tipo_rps')->default(1); // 1=RPS, 2=Misto, 3=Cupom
            $table->date('data_emissao');
            $table->date('data_competencia');

            // Serviço
            $table->text('discriminacao');
            $table->string('item_lista_servico', 10);    // código LC 116/03
            $table->string('codigo_cnae', 10)->nullable();
            $table->string('codigo_tributacao_municipio', 20)->nullable();
            $table->string('codigo_municipio_prestacao', 10)->nullable();
            $table->tinyInteger('exigibilidade_iss')->default(1); // 1=Exigível, 2=NãoIncidência…
            $table->tinyInteger('natureza_operacao')->default(1);  // 1=Tributação no município…
            $table->boolean('optante_simples_nacional')->default(true);
            $table->boolean('incentivador_cultural')->default(false);

            // Valores
            $table->decimal('valor_servico', 15, 2);
            $table->decimal('valor_deducoes', 15, 2)->default(0);
            $table->decimal('valor_pis', 15, 2)->default(0);
            $table->decimal('valor_cofins', 15, 2)->default(0);
            $table->decimal('valor_inss', 15, 2)->default(0);
            $table->decimal('valor_ir', 15, 2)->default(0);
            $table->decimal('valor_csll', 15, 2)->default(0);
            $table->decimal('outras_retencoes', 15, 2)->default(0);
            $table->decimal('desconto_incondicionado', 15, 2)->default(0);
            $table->decimal('desconto_condicionado', 15, 2)->default(0);
            $table->decimal('aliquota_iss', 5, 4)->default(0.0300); // 0.03 = 3%
            $table->boolean('iss_retido')->default(false);
            $table->decimal('valor_iss', 15, 2)->default(0);
            $table->decimal('valor_liquido', 15, 2)->default(0);

            // Tomador (campos desnormalizados para rastreabilidade)
            $table->string('tomador_tipo', 2)->nullable();             // PF ou PJ
            $table->string('tomador_cpf_cnpj', 18)->nullable();
            $table->string('tomador_im', 20)->nullable();
            $table->string('tomador_razao_social')->nullable();
            $table->string('tomador_email')->nullable();
            $table->string('tomador_telefone', 20)->nullable();
            $table->string('tomador_logradouro')->nullable();
            $table->string('tomador_numero', 20)->nullable();
            $table->string('tomador_complemento')->nullable();
            $table->string('tomador_bairro')->nullable();
            $table->string('tomador_cidade')->nullable();
            $table->string('tomador_uf', 2)->nullable();
            $table->string('tomador_cep', 9)->nullable();
            $table->string('tomador_codigo_municipio', 10)->nullable();

            // Retorno da prefeitura
            $table->enum('status', [
                'RASCUNHO',
                'ENVIANDO',
                'AUTORIZADA',
                'CANCELADA',
                'ERRO',
                'REJEITADA',
            ])->default('RASCUNHO');
            $table->string('numero_nfse', 20)->nullable();
            $table->string('codigo_verificacao', 50)->nullable();
            $table->string('numero_lote', 20)->nullable();
            $table->string('protocolo', 50)->nullable();
            $table->string('motivo_cancelamento')->nullable();

            // XMLs
            $table->longText('xml_rps')->nullable();
            $table->longText('xml_retorno')->nullable();
            $table->text('mensagem_retorno')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->unique(['estabelecimento_id', 'numero_rps', 'serie_rps']);
            $table->index(['team_id', 'status']);
            $table->index(['team_id', 'data_emissao']);
            $table->index(['team_id', 'estabelecimento_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('nfse');
    }
}
