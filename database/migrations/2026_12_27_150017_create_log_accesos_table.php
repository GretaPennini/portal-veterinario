<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_accesos', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->integer('id_log', true);
            $table->integer('id_usuario');
            $table->integer('id_clinica')->nullable();
            $table->integer('id_mascota')->nullable();
            $table->integer('id_historial')->nullable();
            $table->enum('accion', ['Consulta', 'Creacion', 'Modificacion', 'Eliminacion', 'Acceso_denegado']);
            $table->dateTime('fecha')->nullable()->useCurrent();
            $table->string('direccion_ip', 45)->nullable();
            $table->string('descripcion', 255)->nullable();

            $table->foreign('id_usuario')->references('id_usuario')->on('usuarios');
            $table->foreign('id_clinica')->references('id_clinica')->on('clinicas');
            $table->foreign('id_mascota')->references('id_mascota')->on('mascotas');
            $table->foreign('id_historial')->references('id_historial')->on('historial_clinico');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_accesos');
    }
};
