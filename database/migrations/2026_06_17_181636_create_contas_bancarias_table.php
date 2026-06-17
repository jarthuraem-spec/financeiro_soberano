<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContasBancariasTable extends Migration
{
    public function up()
    {
        Schema::create('contas_bancarias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->onDelete('cascade');
            $table->foreignId('estabelecimento_id')->nullable()->constrained('estabelecimentos')->onDelete('set null');

            // Banco
            $table->string('codigo_banco', 10);
            $table->string('nome_banco', 100);
            $table->string('nome_conta', 100); // apelido para identificação

            // Agência e conta
            $table->string('agencia', 10);
            $table->string('agencia_digito', 2)->nullable();
            $table->string('conta', 20);
            $table->string('conta_digito', 2)->nullable();
            $table->enum('tipo_conta', ['CORRENTE', 'POUPANCA', 'PAGAMENTO', 'INVESTIMENTO'])->default('CORRENTE');

            // Titular
            $table->string('nome_titular')->nullable();
            $table->string('cpf_cnpj_titular', 18)->nullable();

            // Saldo inicial
            $table->decimal('saldo_inicial', 15, 2)->default(0);
            $table->date('data_saldo_inicial')->nullable();

            // PIX
            $table->string('pix_chave')->nullable();
            $table->enum('pix_tipo', ['CPF', 'CNPJ', 'EMAIL', 'TELEFONE', 'ALEATORIA'])->nullable();

            // Boleto (convênio bancário)
            $table->string('convenio', 20)->nullable();
            $table->string('carteira', 10)->nullable();
            $table->string('variacao_carteira', 5)->nullable();

            // Controle
            $table->boolean('ativo')->default(true);
            $table->text('observacoes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['team_id', 'ativo']);
            $table->index(['team_id', 'estabelecimento_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('contas_bancarias');
    }
}
