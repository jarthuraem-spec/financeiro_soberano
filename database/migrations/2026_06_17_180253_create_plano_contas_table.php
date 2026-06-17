<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePlanoContasTable extends Migration
{
    public function up()
    {
        Schema::create('plano_contas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('codigo', 20);
            $table->string('nome', 200);
            $table->enum('tipo', ['ATIVO', 'PASSIVO', 'PATRIMONIO', 'RECEITA', 'DESPESA', 'CUSTO']);
            $table->enum('natureza', ['DEVEDORA', 'CREDORA']);
            $table->tinyInteger('nivel')->default(1);
            $table->boolean('aceita_lancamento')->default(false);
            $table->boolean('ativo')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['team_id', 'codigo']);
            $table->index(['team_id', 'parent_id']);

            $table->foreign('parent_id')
                  ->references('id')
                  ->on('plano_contas')
                  ->onDelete('restrict');
        });
    }

    public function down()
    {
        Schema::dropIfExists('plano_contas');
    }
}
