<?php

namespace App\Console\Commands;

use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

#[Signature('app:crear-administrador')]
#[Description('Crear el administrador inicial del Portal Veterinario')]
class CrearAdministrador extends Command
{
    // Ejecutar el comando de creación del administrador
    public function handle(): int
    {
        // Obtener el rol de administrador
        $rol = Rol::where('nombre', 'Administrador')->first();

        if (!$rol) {

            $this->error('El rol Administrador no existe en la base de datos.');

            return self::FAILURE;
        }

        // Comprobar si ya existe un administrador
        if (Usuario::where('id_rol', $rol->id_rol)->exists()) {

            $this->warn('Ya existe un administrador en el portal.');

            return self::FAILURE;
        }

        $this->info('Creación del administrador inicial del Portal Veterinario');

        // Solicitar los datos del administrador
        $nombre = $this->ask('Nombre');

        $apellidos = $this->ask('Apellidos');

        $email = Str::lower(
            trim((string) $this->ask('Correo electrónico'))
        );

        // Solicitar la contraseña sin mostrarla en la terminal
        $password = $this->secret('Contraseña', false);

        $confirmacion = $this->secret('Confirmar contraseña', false);

        // Validar los datos introducidos
        $validador = Validator::make([
            'nombre' => $nombre,
            'apellidos' => $apellidos,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $confirmacion,
        ], [
            'nombre' => ['required', 'string', 'max:50'],
            'apellidos' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:usuarios,email'],
            'password' => [
                'required',
                'string',
                'min:12',
                'max:72',
                'confirmed',
                function ($attribute, $value, $fail) {
                    if (is_string($value) && strlen($value) > 72) {
                        $fail('La contraseña supera la longitud admitida.');
                    }
                },
            ],
        ], [
            'required' => 'El campo :attribute es obligatorio.',
            'email.email' => 'Introduce un correo electrónico válido.',
            'email.unique' => 'El correo electrónico ya está registrado.',
            'password.min' => 'La contraseña debe tener al menos 12 caracteres.',
            'password.max' => 'La contraseña no puede superar los 72 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        // Mostrar los errores de validación
        if ($validador->fails()) {

            foreach ($validador->errors()->all() as $error) {

                $this->error($error);

            }

            return self::FAILURE;
        }

        // Crear el administrador de forma controlada
        try {

            $creado = DB::transaction(function () use (
                $rol,
                $nombre,
                $apellidos,
                $email,
                $password
            ) {

                // Bloquear el rol durante la creación
                $rolAdministrador = Rol::whereKey($rol->id_rol)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Evitar la creación simultánea de administradores iniciales
                if (Usuario::where('id_rol', $rolAdministrador->id_rol)->exists()) {

                    return false;
                }

                // Crear el usuario
                $usuario = new Usuario([
                    'nombre' => $nombre,
                    'apellidos' => $apellidos,
                    'email' => $email,
                    'contrasena' => $password,
                ]);

                // Asignar el rol de administrador y activar su cuenta
                $usuario->rol()->associate($rolAdministrador);
                $usuario->activo = true;

                // Guardar el usuario aplicando el hash definido en el modelo
                $usuario->save();

                return true;

            });

        } catch (UniqueConstraintViolationException $exception) {

            $this->error('El correo electrónico ya está registrado.');

            return self::FAILURE;
        }

        // Comprobar si se ha realizado la creación
        if (!$creado) {

            $this->warn('Ya existe un administrador en el portal.');

            return self::FAILURE;
        }

        // Mostrar el resultado de la operación
        $this->info('Administrador creado correctamente.');

        $this->line('Ya puedes iniciar sesión con la cuenta administrativa.');

        return self::SUCCESS;
    }
}