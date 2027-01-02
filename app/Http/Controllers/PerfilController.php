<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class PerfilController extends Controller
{
    //Mostrar el perfil del usuario autenticado
    public function mostrar(Request $request)
    {
        $usuario = $request->user();

        Gate::authorize('view', $usuario);

        return view('perfil.index', compact('usuario'));
    }

    //Actualizar los datos personales
    public function actualizarDatos(Request $request)
    {
        $usuario = $request->user();

        Gate::authorize('update', $usuario);

        //Normalizar el correo electrónico
        if (is_string($request->input('email'))) {
            $request->merge([
                'email' => mb_strtolower(trim($request->input('email'))),
            ]);
        }

        $cambiaCorreo = $request->input('email') !== $usuario->email;

        //Validar los datos personales
        $datos = $request->validateWithBag('datos', [
            'nombre' => ['required', 'string', 'max:50'],
            'apellidos' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('usuarios', 'email')
                    ->ignore($usuario->id_usuario, 'id_usuario'),
            ],
            'telefono' => ['nullable', 'string', 'max:20'],
            'direccion' => ['nullable', 'string', 'max:200'],
            'current_password' => [
                'nullable',
                Rule::requiredIf($cambiaCorreo),
                'current_password',
            ],
        ], [
            'current_password.required' =>
                'Introduce tu contraseña actual para cambiar el correo electrónico.',
            'current_password.current_password' =>
                'La contraseña actual no es correcta.',
        ]);

        //La contraseña actual solo se utiliza para verificar la identidad
        unset($datos['current_password']);

        $usuario->fill($datos);
        $usuario->save();

        return redirect()->route('perfil')
            ->with('success', 'Tus datos personales se han actualizado correctamente.');
    }

    //Mostrar la fotografía privada del usuario autenticado
    public function mostrarFotografia(Request $request)
    {
        $usuario = $request->user();

        Gate::authorize('view', $usuario);

        $ruta = $usuario->fotografia;

        abort_unless(
            $ruta
            && str_starts_with($ruta, 'perfiles/')
            && Storage::disk('local')->exists($ruta),
            404
        );

        return Storage::disk('local')->response(
            $ruta,
            null,
            [
                'Cache-Control' => 'private, no-store',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    //Subir o sustituir la fotografía de perfil
    public function actualizarFotografia(Request $request)
    {
        $usuario = $request->user();

        Gate::authorize('cambiarFotografia', $usuario);

        //Validar el formato, peso y dimensiones de la imagen
        $request->validateWithBag('fotografia', [
            'fotografia' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
                'dimensions:max_width=2048,max_height=2048',
            ],
        ], [
            'fotografia.required' => 'Selecciona una fotografía.',
            'fotografia.image' => 'El archivo debe ser una imagen válida.',
            'fotografia.mimes' => 'Solo se permiten imágenes JPG, PNG y WEBP.',
            'fotografia.max' => 'La fotografía no puede superar los 2 MB.',
            'fotografia.dimensions' => 'La imagen no puede superar los 2048 píxeles de ancho o alto.',
        ]);

        //Conservar la ruta de la fotografía anterior
        $fotografiaAnterior = $usuario->fotografia;

        //Guardar la nueva fotografía con un nombre generado automáticamente
        $ruta = $request->file('fotografia')->store('perfiles', 'local');

        if (!$ruta) {
            return back()->withErrors([
                'fotografia' => 'No se ha podido guardar la fotografía.',
            ], 'fotografia');
        }

        //Actualizar la ruta almacenada en la base de datos
        try {
            $usuario->fotografia = $ruta;
            $usuario->save();
        } catch (Throwable $excepcion) {
            Storage::disk('local')->delete($ruta);

            throw $excepcion;
        }

        //Eliminar la fotografía anterior una vez guardada la nueva
        if ($fotografiaAnterior
            && str_starts_with($fotografiaAnterior, 'perfiles/')) {
            Storage::disk('local')->delete($fotografiaAnterior);
        }

        return redirect()->route('perfil')
            ->with('success', 'Tu fotografía de perfil se ha actualizado correctamente.');
    }

    //Eliminar la fotografía y recuperar las iniciales
    public function eliminarFotografia(Request $request)
    {
        $usuario = $request->user();

        Gate::authorize('cambiarFotografia', $usuario);

        $fotografiaAnterior = $usuario->fotografia;

        //Eliminar la referencia de la base de datos
        $usuario->fotografia = null;
        $usuario->save();

        //Eliminar el archivo del almacenamiento privado
        if ($fotografiaAnterior
            && str_starts_with($fotografiaAnterior, 'perfiles/')) {
            Storage::disk('local')->delete($fotografiaAnterior);
        }

        return redirect()->route('perfil')
            ->with('success', 'Tu fotografía de perfil se ha eliminado correctamente.');
    }

    //Cambiar la contraseña de acceso
    public function actualizarContrasena(Request $request)
    {
        $usuario = $request->user();

        Gate::authorize('cambiarContrasena', $usuario);

        $datos = $request->validateWithBag('contrasena', [
            'current_password' => ['required', 'current_password'],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'different:current_password',
                function ($atributo, $valor, $fallo) {
                    if (strlen($valor) > 72) {
                        $fallo('La contraseña no puede superar los 72 bytes.');
                    }
                },
            ],
        ], [
            'current_password.required' => 'Introduce tu contraseña actual.',
            'current_password.current_password' => 'La contraseña actual no es correcta.',
            'password.required' => 'Introduce una nueva contraseña.',
            'password.min' => 'La nueva contraseña debe contener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'password.different' => 'La nueva contraseña debe ser diferente de la actual.',
        ]);

        //El modelo Usuario aplica automáticamente el hash seguro
        $usuario->contrasena = $datos['password'];

        //Invalidar los tokens anteriores de recordar sesión
        $usuario->setRememberToken(Str::random(60));

        $usuario->save();

        //Regenerar la sesión actual por seguridad
        $request->session()->regenerate(true);

        return redirect()->route('perfil')
            ->with('success', 'Tu contraseña se ha actualizado correctamente.');
    }
}