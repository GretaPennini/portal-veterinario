<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vacunas', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->integer('id_vacuna', true);
            $table->integer('id_historial');
            $table->integer('id_vacuna_catalogo');
            $table->string('laboratorio', 100)->nullable();
            $table->string('numero_lote', 50)->nullable();
            $table->date('fecha_administracion');
            $table->date('proxima_dosis')->nullable();
            $table->text('observaciones')->nullable();

            $table->foreign('id_vacuna_catalogo')->references('id_vacuna_catalogo')->on('vacunas_catalogo');
            $table->foreign('id_historial')->references('id_historial')->on('historial_clinico');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vacunas');
    }
};
