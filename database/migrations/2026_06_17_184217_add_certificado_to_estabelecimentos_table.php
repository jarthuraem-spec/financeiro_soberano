<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCertificadoToEstabelecimentosTable extends Migration
{
    public function up()
    {
        Schema::table('estabelecimentos', function (Blueprint $table) {
            $table->string('certificado_digital_path')->nullable()->after('senha_prefeitura');
            $table->text('senha_certificado')->nullable()->after('certificado_digital_path'); // encrypted
            $table->enum('ambiente_nfse', ['PRODUCAO', 'HOMOLOGACAO'])->default('HOMOLOGACAO')->after('senha_certificado');
        });
    }

    public function down()
    {
        Schema::table('estabelecimentos', function (Blueprint $table) {
            $table->dropColumn(['certificado_digital_path', 'senha_certificado', 'ambiente_nfse']);
        });
    }
}
