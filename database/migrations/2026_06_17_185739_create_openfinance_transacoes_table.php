<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOpenfinanceTransacoesTable extends Migration
{
    public function up()
    {
        Schema::create('openfinance_transacoes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('team_id');
            $table->unsignedBigInteger('conta_id');
            $table->unsignedBigInteger('titulo_id')->nullable();
            $table->string('transaction_id', 200);
            $table->enum('tipo', ['DEBITO', 'CREDITO']);
            $table->decimal('valor', 15, 2);
            $table->string('descricao', 500)->nullable();
            $table->string('nome_contraparte', 200)->nullable();
            $table->string('cpf_cnpj_contraparte', 20)->nullable();
            $table->string('tipo_operacao', 60)->nullable();
            $table->string('numero_documento', 100)->nullable();
            $table->date('data_transacao');
            $table->date('data_lancamento')->nullable();
            $table->string('status_transacao', 40)->default('DISPONIVEL');
            $table->boolean('importada')->default(false);
            $table->timestamps();

            $table->foreign('conta_id')->references('id')->on('openfinance_contas')->onDelete('cascade');
            $table->unique(['conta_id', 'transaction_id']);
            $table->index('team_id');
            $table->index(['team_id', 'importada']);
            $table->index('data_transacao');
        });
    }

    public function down()
    {
        Schema::dropIfExists('openfinance_transacoes');
    }
}
