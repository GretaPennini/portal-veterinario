<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('citas', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->integer('id_cita', true);
            $table->integer('id_mascota');
            $table->integer('id_clinica');
            $table->integer('id_veterinario');
            $table->dateTime('fecha_hora');
            $table->string('motivo', 255);
            $table->enum('estado', ['Pendiente', 'Confirmada', 'Realizada', 'Cancelada'])->default('Pendiente');
            $table->text('observaciones')->nullable();

            $table->index(['id_veterinario', 'fecha_hora'], 'citas_index_3');
            $table->foreign('id_mascota')->references('id_mascota')->on('mascotas');
            $table->foreign('id_clinica')->references('id_clinica')->on('clinicas');
            $table->foreign('id_veterinario')->references('id_veterinario')->on('veterinarios');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};
