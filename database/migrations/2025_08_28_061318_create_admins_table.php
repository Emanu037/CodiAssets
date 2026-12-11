<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('admins', function (Blueprint $table) {
            $table->string('matricula', 20)->primary();  // Chave primária
            $table->string('nome_completo');             // Nome completo
            $table->string('senha');                     // Senha
            $table->timestamps();                        // created_at e updated_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('admins');
    }
};