<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personal_clinica', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->integer('id_personal', true);
            $table->integer('id_usuario');
            $table->integer('id_clinica');
            $table->string('cargo', 50);
            $table->boolean('activo')->default(true);

            $table->unique(['id_usuario', 'id_clinica'], 'personal_clinica_index_0');
            $table->foreign('id_usuario')->references('id_usuario')->on('usuarios');
            $table->foreign('id_clinica')->references('id_clinica')->on('clinicas');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personal_clinica');
    }
};
