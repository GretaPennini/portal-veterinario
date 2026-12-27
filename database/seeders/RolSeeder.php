<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolSeeder extends Seeder
{
    // Insertar los roles iniciales del portal veterinario.
    public function run(): void
    {
        $roles = [
            [
                'nombre' => 'Administrador',
                'descripcion' => 'Administración general del sistema.'
            ],
            [
                'nombre' => 'Dueño',
                'descripcion' => 'Gestión y consulta de sus mascotas.'
            ],
            [
                'nombre' => 'Veterinario',
                'descripcion' => 'Gestión de la información clínica autorizada.'
            ],
            [
                'nombre' => 'Personal de clínica',
                'descripcion' => 'Gestión de las tareas de la clínica.'
            ]
        ];

        foreach ($roles as $rol) {
            DB::table('roles')->updateOrInsert(
                ['nombre' => $rol['nombre']],
                ['descripcion' => $rol['descripcion']]
            );
        }
    }
}