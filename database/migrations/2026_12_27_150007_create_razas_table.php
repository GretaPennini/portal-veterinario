<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('razas', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->integer('id_raza', true);
            $table->integer('id_especie');
            $table->string('nombre', 80);

            $table->unique(['id_especie', 'nombre'], 'razas_index_1');
            $table->foreign('id_especie')->references('id_especie')->on('especies');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('razas');
    }
};
