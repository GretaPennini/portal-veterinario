<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notificaciones', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->integer('id_notificacion', true);
            $table->integer('id_usuario');
            $table->integer('id_mascota')->nullable();
            $table->enum('tipo', ['Cita', 'Vacuna', 'Desparasitacion', 'Tratamiento', 'Pedido', 'General']);
            $table->string('titulo', 150);
            $table->text('mensaje');
            $table->dateTime('fecha_creacion')->nullable()->useCurrent();
            $table->dateTime('fecha_programada')->nullable();
            $table->dateTime('fecha_envio')->nullable();
            $table->boolean('enviada')->default(false);
            $table->boolean('leida')->default(false);

            $table->foreign('id_usuario')->references('id_usuario')->on('usuarios');
            $table->foreign('id_mascota')->references('id_mascota')->on('mascotas');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notificaciones');
    }
};
