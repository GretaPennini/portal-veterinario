<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('historial_clinico', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->integer('id_historial', true);
            $table->integer('id_mascota');
            $table->integer('id_veterinario');
            $table->integer('id_clinica');
            $table->integer('id_cita')->nullable()->unique();
            $table->dateTime('fecha');
            $table->string('motivo_consulta', 255)->nullable();
            $table->text('diagnostico')->nullable();
            $table->text('observaciones')->nullable();
            $table->decimal('peso', 6, 2)->nullable();

            $table->foreign('id_mascota')->references('id_mascota')->on('mascotas');
            $table->foreign('id_veterinario')->references('id_veterinario')->on('veterinarios');
            $table->foreign('id_clinica')->references('id_clinica')->on('clinicas');
            $table->foreign('id_cita')->references('id_cita')->on('citas');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historial_clinico');
    }
};
