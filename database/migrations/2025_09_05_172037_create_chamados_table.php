<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('chamados', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patrimonio_id')->constrained()->onDelete('cascade');
            $table->string('titulo', 255);
            $table->text('descricao');
            $table->enum('status', ['aberto', 'em_andamento', 'resolvido', 'fechado'])->default('aberto');
            $table->date('data_abertura');
            $table->date('data_resolucao')->nullable();
            $table->text('solucao')->nullable();
            $table->timestamps();
            
            // Índices
            $table->index('patrimonio_id');
            $table->index('status');
        });
    }

    public function down()
    {
        Schema::dropIfExists('chamados');
    }
};