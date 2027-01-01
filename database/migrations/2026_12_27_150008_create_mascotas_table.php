<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mascotas', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->integer('id_mascota', true);
            $table->integer('id_usuario');
            $table->integer('id_raza');
            $table->string('nombre', 50);
            $table->enum('sexo', ['Macho', 'Hembra', 'Desconocido'])->nullable();
            $table->date('fecha_nacimiento')->nullable();
            $table->string('numero_microchip', 30)->nullable()->unique();
            $table->decimal('peso', 6, 2)->nullable();
            $table->boolean('esterilizado')->nullable()->default(false);
            $table->string('fotografia', 255)->nullable();
            $table->text('observaciones')->nullable();
            $table->boolean('activo')->default(true);

            $table->foreign('id_raza')->references('id_raza')->on('razas');
            $table->foreign('id_usuario')->references('id_usuario')->on('usuarios');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mascotas');
    }
};
