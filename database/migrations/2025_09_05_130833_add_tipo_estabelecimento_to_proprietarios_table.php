<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('proprietarios', function (Blueprint $table) {
            $table->enum('tipo_estabelecimento', [
                'apae', 'cmei', 'escola', 'externo', 'appdf', 'aproaut', 'sme', 'caic'
            ])->nullable()->after('tipo');
        });
    }

    public function down()
    {
        Schema::table('proprietarios', function (Blueprint $table) {
            $table->dropColumn('tipo_estabelecimento');
        });
    }
};