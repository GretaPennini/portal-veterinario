<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('veterinarios', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->integer('id_veterinario', true);
            $table->integer('id_usuario')->unique();
            $table->integer('id_clinica');
            $table->string('numero_colegiado', 30)->unique();
            $table->string('especialidad', 100)->nullable();
            $table->boolean('por_defecto')->default(false);
            $table->boolean('activo')->default(true);

            $table->foreign('id_usuario')->references('id_usuario')->on('usuarios');
            $table->foreign('id_clinica')->references('id_clinica')->on('clinicas');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('veterinarios');
    }
};
