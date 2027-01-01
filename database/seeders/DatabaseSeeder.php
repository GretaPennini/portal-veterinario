<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // Ejecutar los seeders iniciales del proyecto.
    public function run(): void
    {
        $this->call([
            RolSeeder::class,
        ]);
    }
}