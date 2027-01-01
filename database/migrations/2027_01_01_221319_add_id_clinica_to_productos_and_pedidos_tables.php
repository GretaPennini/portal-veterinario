<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Incorporar las relaciones de la tienda con las clínicas.
    public function up(): void
    {
        // Evitar asignar productos o pedidos existentes a una clínica incorrecta.
        if (DB::table('productos')->exists() || DB::table('pedidos')->exists()) {
            throw new \RuntimeException(
                'Existen productos o pedidos que deben asignarse a una clínica antes de ejecutar esta migración.'
            );
        }

        // Relacionar cada producto con su clínica.
        Schema::table('productos', function (Blueprint $table) {

            $table->integer('id_clinica')->after('id_categoria');

            $table->foreign('id_clinica')
                  ->references('id_clinica')
                  ->on('clinicas');

        });

        // Relacionar cada pedido con su clínica.
        Schema::table('pedidos', function (Blueprint $table) {

            $table->integer('id_clinica')->after('id_usuario');

            $table->foreign('id_clinica')
                  ->references('id_clinica')
                  ->on('clinicas');

        });
    }

    // Deshacer las modificaciones de la tienda.
    public function down(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {

            $table->dropForeign(['id_clinica']);
            $table->dropColumn('id_clinica');

        });

        Schema::table('productos', function (Blueprint $table) {

            $table->dropForeign(['id_clinica']);
            $table->dropColumn('id_clinica');

        });
    }
};