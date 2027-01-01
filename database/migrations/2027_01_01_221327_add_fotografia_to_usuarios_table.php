<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Añadir la fotografía opcional al perfil del usuario.
    public function up(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {

            $table->string('fotografia', 255)
                  ->nullable()
                  ->after('direccion');

        });
    }

    // Eliminar el campo de fotografía.
    public function down(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {

            $table->dropColumn('fotografia');

        });
    }
};