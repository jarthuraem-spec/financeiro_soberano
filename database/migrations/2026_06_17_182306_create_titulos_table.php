<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTitulosTable extends Migration
{
    public function up()
    {
        Schema::create('titulos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->onDelete('cascade');
            $table->foreignId('estabelecimento_id')->nullable()->constrained('estabelecimentos')->onDelete('set null');
            $table->foreignId('pessoa_id')->nullable()->constrained('pessoas')->onDelete('set null');
            $table->foreignId('conta_bancaria_id')->nullable()->constrained('contas_bancarias')->onDelete('set null');
            $table->unsignedBigInteger('plano_conta_id')->nullable();

            // Tipo e identificação
            $table->enum('tipo', ['PAGAR', 'RECEBER']);
            $table->string('numero_documento', 50)->nullable();
            $table->string('descricao');
            $table->string('categoria', 100)->nullable();

            // Valores
            $table->decimal('valor_original', 15, 2);
            $table->decimal('valor_desconto', 15, 2)->default(0);
            $table->decimal('valor_acrescimo', 15, 2)->default(0);
            $table->decimal('valor_pago', 15, 2)->default(0);

            // Datas
            $table->date('data_emissao');
            $table->date('data_vencimento');
            $table->date('data_pagamento')->nullable();
            $table->date('data_competencia')->nullable();

            // Status
            $table->enum('status', ['ABERTO', 'PAGO', 'PARCIAL', 'VENCIDO', 'CANCELADO'])->default('ABERTO');

            // Parcelamento
            $table->tinyInteger('parcela_atual')->default(1);
            $table->tinyInteger('total_parcelas')->default(1);
            $table->uuid('grupo_parcelas')->nullable();

            // Controle
            $table->text('observacoes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['team_id', 'tipo', 'status']);
            $table->index(['team_id', 'data_vencimento']);
            $table->index(['team_id', 'pessoa_id']);
            $table->index('grupo_parcelas');

            $table->foreign('plano_conta_id')
                  ->references('id')
                  ->on('plano_contas')
                  ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('titulos');
    }
}
