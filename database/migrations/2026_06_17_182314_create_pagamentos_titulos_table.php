<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePagamentosTitulosTable extends Migration
{
    public function up()
    {
        Schema::create('pagamentos_titulos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('titulo_id')->constrained('titulos')->onDelete('cascade');
            $table->foreignId('conta_bancaria_id')->nullable()->constrained('contas_bancarias')->onDelete('set null');

            $table->decimal('valor', 15, 2);
            $table->decimal('desconto', 15, 2)->default(0);
            $table->decimal('acrescimo', 15, 2)->default(0);
            $table->date('data_pagamento');
            $table->text('observacoes')->nullable();
            $table->timestamps();

            $table->index('titulo_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('pagamentos_titulos');
    }
}
