<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOpenfinanceContasTable extends Migration
{
    public function up()
    {
        Schema::create('openfinance_contas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('team_id');
            $table->unsignedBigInteger('conexao_id');
            $table->unsignedBigInteger('conta_bancaria_id')->nullable();
            $table->string('account_id', 200);
            $table->string('tipo', 60)->default('CONTA_DEPOSITO_A_VISTA');
            $table->string('subtipo', 60)->nullable();
            $table->string('nome_titular', 200)->nullable();
            $table->string('cpf_cnpj_titular', 20)->nullable();
            $table->string('numero_agencia', 10)->nullable();
            $table->string('digito_agencia', 5)->nullable();
            $table->string('numero_conta', 20)->nullable();
            $table->string('digito_conta', 5)->nullable();
            $table->string('moeda', 3)->default('BRL');
            $table->decimal('saldo_disponivel', 15, 2)->default(0);
            $table->decimal('saldo_bloqueado', 15, 2)->default(0);
            $table->decimal('saldo_total', 15, 2)->default(0);
            $table->dateTime('data_saldo')->nullable();
            $table->boolean('ativo')->default(true);
            $table->timestamps();

            $table->foreign('conexao_id')->references('id')->on('openfinance_conexoes')->onDelete('cascade');
            $table->unique(['conexao_id', 'account_id']);
            $table->index('team_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('openfinance_contas');
    }
}
