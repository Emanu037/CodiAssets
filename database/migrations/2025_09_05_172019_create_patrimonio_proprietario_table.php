<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('patrimonio_proprietario', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patrimonio_id')->constrained()->onDelete('cascade');
            $table->foreignId('proprietario_id')->constrained()->onDelete('cascade');
            $table->date('data_inicio');
            $table->date('data_fim')->nullable();
            $table->boolean('atual')->default(false);
            $table->timestamps();
            
            // Índices
            $table->index(['patrimonio_id', 'proprietario_id']);
            $table->index('atual');
        });
    }

    public function down()
    {
        Schema::dropIfExists('patrimonio_proprietario');
    }
};