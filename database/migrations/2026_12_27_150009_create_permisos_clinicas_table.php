<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permisos_clinicas', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->integer('id_permiso', true);
            $table->integer('id_mascota');
            $table->integer('id_clinica');
            $table->integer('otorgado_por')->nullable();
            $table->dateTime('fecha_solicitud')->nullable()->useCurrent();
            $table->dateTime('fecha_autorizacion')->nullable();
            $table->dateTime('fecha_caducidad')->nullable();
            $table->dateTime('fecha_revocacion')->nullable();
            $table->enum('estado', ['Pendiente', 'Autorizado', 'Revocado', 'Rechazado'])->default('Pendiente');

            $table->unique(['id_mascota', 'id_clinica'], 'permisos_clinicas_index_2');
            $table->foreign('id_mascota')->references('id_mascota')->on('mascotas');
            $table->foreign('id_clinica')->references('id_clinica')->on('clinicas');
            $table->foreign('otorgado_por')->references('id_usuario')->on('usuarios');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permisos_clinicas');
    }
};
