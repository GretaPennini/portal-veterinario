<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vacunas_catalogo', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->integer('id_vacuna_catalogo', true);
            $table->integer('id_especie');
            $table->string('nombre', 100);
            $table->text('descripcion')->nullable();
            $table->integer('intervalo_dias')->nullable();
            $table->boolean('activo')->default(true);

            $table->foreign('id_especie')->references('id_especie')->on('especies');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vacunas_catalogo');
    }
};
