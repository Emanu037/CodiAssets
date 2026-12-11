<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('proprietarios', function (Blueprint $table) {
            $table->id();
            $table->enum('tipo', ['professor', 'estabelecimento']);
            $table->string('nome');
            $table->string('matricula')->nullable();
            $table->string('lotacao')->nullable();
            $table->string('endereco')->nullable();
            $table->string('ramal')->nullable();
            $table->string('email')->nullable();
            $table->enum('tipo_estabelecimento', ['APAE', 'CMEI', 'Escola', 'Externo', 'APPDF', 'APROAUT', 'SME', 'CAICA' ])->nullable();
            $table->enum('situacao', ['ativo', 'inativo'])->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('proprietarios');
    }
};