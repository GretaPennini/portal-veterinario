<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tratamientos', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->integer('id_tratamiento', true);
            $table->integer('id_historial');
            $table->string('medicamento', 100);
            $table->string('dosis', 100)->nullable();
            $table->string('frecuencia', 100)->nullable();
            $table->date('fecha_inicio');
            $table->date('fecha_fin')->nullable();
            $table->text('instrucciones')->nullable();
            $table->enum('estado', ['Activo', 'Finalizado', 'Suspendido'])->default('Activo');

            $table->foreign('id_historial')->references('id_historial')->on('historial_clinico');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tratamientos');
    }
};
