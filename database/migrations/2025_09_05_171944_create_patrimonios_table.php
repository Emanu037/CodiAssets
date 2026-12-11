<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('patrimonios', function (Blueprint $table) {
            $table->id();
            $table->enum('tipo', ['notebook', 'outros']);
            $table->string('marca_modelo', 255);
            $table->string('service_tag', 255)->nullable(); // Somente para notebooks
            $table->string('numero_patrimonio', 255)->unique();
            $table->enum('status', ['ativo', 'inativo', 'manutencao'])->default('ativo');
            $table->string('local', 255)->nullable(); // Somente para tipo 'outros'
            $table->string('conta', 255)->nullable(); // Somente para tipo 'notebook'
            $table->foreignId('proprietario_atual_id')->nullable()->constrained('proprietarios')->onDelete('set null');
            $table->timestamps();
            
            // Índices
            $table->index('numero_patrimonio');
            $table->index('status');
            $table->index('tipo');
        });
    }

    public function down()
    {
        Schema::dropIfExists('patrimonios');
    }
};