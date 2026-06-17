<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOpenfinanceConexoesTable extends Migration
{
    public function up()
    {
        Schema::create('openfinance_conexoes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('team_id');
            $table->unsignedBigInteger('estabelecimento_id')->nullable();
            $table->string('codigo_banco', 10);
            $table->string('nome_banco', 150);
            $table->string('logo_url', 500)->nullable();
            $table->enum('ambiente', ['SANDBOX', 'PRODUCAO'])->default('SANDBOX');
            $table->string('consent_id', 200)->nullable();
            $table->text('access_token')->nullable();
            $table->text('refresh_token')->nullable();
            $table->dateTime('token_expires_at')->nullable();
            $table->enum('status', ['PENDENTE', 'AUTORIZADA', 'EXPIRADA', 'REVOGADA', 'ERRO'])->default('PENDENTE');
            $table->text('error_message')->nullable();
            $table->dateTime('ultima_sincronizacao')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('team_id');
            $table->index(['team_id', 'status']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('openfinance_conexoes');
    }
}
