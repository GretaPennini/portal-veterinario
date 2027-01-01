<?php

namespace Database\Factories;

use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<Usuario>
 */
class UsuarioFactory extends Factory
{
    // Modelo asociado a la factory
    protected $model = Usuario::class;

    // Contraseña reutilizada para los usuarios de prueba
    protected static ?string $password;

    // Generación de datos ficticios de usuario
    public function definition(): array
    {
        return [
            'id_rol' => fn () => Rol::where('nombre', 'Dueño')
                ->firstOrFail()
                ->id_rol,

            'nombre' => fake()->firstName(),

            'apellidos' => fake()->lastName() . ' ' . fake()->lastName(),

            'email' => fake()->unique()->safeEmail(),

            'contrasena' => static::$password ??= Hash::make('password'),

            'telefono' => null,

            'direccion' => null,

            'fecha_registro' => now(),

            'activo' => true,
        ];
    }
}