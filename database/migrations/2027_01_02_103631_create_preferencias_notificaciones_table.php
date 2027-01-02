<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crear la tabla de preferencias de notificaciones.
     */
    public function up(): void
    {
        Schema::create('preferencias_notificaciones', function (Blueprint $table) {

            $table->integer('id_preferencia', true);
            $table->integer('id_usuario');
            $table->string('tipo', 40);
            $table->unsignedSmallInteger('antelacion_horas')
                ->default(0);

            $table->boolean('activo')
                ->default(true);

            //Relación con el usuario propietario de la preferencia
            $table->foreign('id_usuario')
                ->references('id_usuario')
                ->on('usuarios')
                ->cascadeOnDelete();

            //Impedir preferencias duplicadas
            $table->unique(
                ['id_usuario', 'tipo', 'antelacion_horas'],
                'uq_preferencias_usuario_tipo_horas'
            );

        });
    }

    /**
     * Eliminar la tabla al revertir la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('preferencias_notificaciones');
    }
};