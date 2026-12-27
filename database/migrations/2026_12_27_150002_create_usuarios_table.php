<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->integer('id_usuario', true);
            $table->integer('id_rol');
            $table->string('nombre', 50);
            $table->string('apellidos', 100);
            $table->string('email', 150)->unique();
            $table->string('contrasena', 255);
            $table->string('telefono', 20)->nullable();
            $table->string('direccion', 200)->nullable();
            $table->dateTime('fecha_registro')->nullable()->useCurrent();
            $table->boolean('activo')->default(true);

            $table->foreign('id_rol')->references('id_rol')->on('roles');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
