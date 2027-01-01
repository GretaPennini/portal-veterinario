<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('desparasitaciones', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->integer('id_desparasitacion', true);
            $table->integer('id_historial');
            $table->string('producto', 100);
            $table->enum('tipo', ['Interna', 'Externa', 'Ambas'])->nullable();
            $table->string('dosis', 100)->nullable();
            $table->date('fecha_administracion');
            $table->date('proxima_dosis')->nullable();
            $table->text('observaciones')->nullable();

            $table->foreign('id_historial')->references('id_historial')->on('historial_clinico');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('desparasitaciones');
    }
};
