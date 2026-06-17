<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEstabelecimentosTable extends Migration
{
    public function up()
    {
        Schema::create('estabelecimentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->onDelete('cascade');
            $table->foreignId('pessoa_id')->nullable()->constrained('pessoas')->onDelete('set null');

            // Identificação
            $table->string('razao_social');
            $table->string('nome_fantasia')->nullable();
            $table->string('cnpj', 18)->unique();
            $table->string('im', 20)->nullable();      // Inscrição Municipal
            $table->string('ie', 20)->nullable();      // Inscrição Estadual

            // Regime tributário
            $table->enum('regime_tributario', [
                'SIMPLES_NACIONAL', 'MEI', 'LUCRO_PRESUMIDO', 'LUCRO_REAL'
            ])->default('SIMPLES_NACIONAL');

            // NFS-e / Prefeitura
            $table->enum('prefeitura', [
                'SAO_PAULO', 'GUARULHOS', 'OUTRA'
            ])->default('SAO_PAULO');
            $table->string('municipio_ibge', 10)->nullable(); // código IBGE do município
            $table->string('codigo_servico', 10)->nullable(); // código LC 116/03
            $table->string('descricao_servico')->nullable();
            $table->decimal('aliquota_iss', 5, 2)->default(2.00);
            $table->boolean('optante_simples')->default(true);
            $table->boolean('incentivador_cultural')->default(false);

            // Credenciais prefeitura (criptografadas)
            $table->string('login_prefeitura')->nullable();
            $table->text('senha_prefeitura')->nullable(); // encrypted

            // Contato
            $table->string('email')->nullable();
            $table->string('telefone', 20)->nullable();
            $table->string('site')->nullable();

            // Endereço
            $table->string('cep', 9)->nullable();
            $table->string('logradouro')->nullable();
            $table->string('numero', 20)->nullable();
            $table->string('complemento')->nullable();
            $table->string('bairro')->nullable();
            $table->string('cidade')->nullable();
            $table->string('uf', 2)->nullable();

            // Logo e controle
            $table->string('logo')->nullable();
            $table->boolean('ativo')->default(true);
            $table->text('observacoes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['team_id', 'ativo']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('estabelecimentos');
    }
}
