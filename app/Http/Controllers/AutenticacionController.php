<?php

namespace App\Http\Controllers;

use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AutenticacionController extends Controller
{
    // Mostrar el formulario de inicio de sesión
    public function mostrarLogin(): View
    {
        return view('auth.login');
    }

    // Procesar el inicio de sesión
    public function login(Request $request): RedirectResponse
    {
        // Normalizar el correo electrónico
        if (is_string($request->input('email'))) {
            $request->merge([
                'email' => Str::lower(trim($request->input('email'))),
            ]);
        }

        // Validar las credenciales
        $credenciales = $request->validate([
            'email' => ['required', 'email', 'max:150'],
            'password' => ['required', 'string'],
            'remember' => ['sometimes', 'boolean'],
        ], [
            'email.required' => 'Introduce tu correo electrónico.',
            'email.email' => 'Introduce un correo electrónico válido.',
            'email.max' => 'El correo electrónico no puede superar los 150 caracteres.',
            'password.required' => 'Introduce tu contraseña.',
        ]);

        // Identificar los intentos mediante correo electrónico y dirección IP
        $clave = 'login:' . hash(
            'sha256',
            $credenciales['email'] . '|' . $request->ip()
        );

        // Limitar los intentos fallidos de inicio de sesión
        if (RateLimiter::tooManyAttempts($clave, 5)) {

            $segundos = RateLimiter::availableIn($clave);

            throw ValidationException::withMessages([
                'email' => "Demasiados intentos. Inténtalo de nuevo en {$segundos} segundos.",
            ]);
        }

        // Comprobar las credenciales y el estado de la cuenta
        if (!Auth::attempt([
            'email' => $credenciales['email'],
            'password' => $credenciales['password'],
            'activo' => true,
        ], $request->boolean('remember'))) {

            // Registrar un intento fallido durante 60 segundos
            RateLimiter::hit($clave, 60);

            throw ValidationException::withMessages([
                'email' => 'Las credenciales no son válidas o la cuenta no está disponible.',
            ]);
        }

        // Limpiar los intentos fallidos tras una autenticación correcta
        RateLimiter::clear($clave);

        // Regenerar el identificador de sesión
        $request->session()->regenerate();

        // Redirigir al usuario
        return redirect()->intended(route('inicio'));
    }

    // Mostrar el formulario de registro
    public function mostrarRegistro(): View
    {
        return view('auth.registro');
    }

    // Registrar un nuevo propietario
    public function registro(Request $request): RedirectResponse
    {
        // Normalizar el correo electrónico
        if (is_string($request->input('email'))) {
            $request->merge([
                'email' => Str::lower(trim($request->input('email'))),
            ]);
        }

        // Validar los datos del formulario
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:50'],
            'apellidos' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:usuarios,email'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'password' => [
                'required',
                'string',
                'min:8',
                'max:72',
                'confirmed',
                function ($attribute, $value, $fail) {
                    if (is_string($value) && strlen($value) > 72) {
                        $fail('La contraseña supera la longitud admitida.');
                    }
                },
            ],
        ], [
            'nombre.required' => 'Introduce tu nombre.',
            'nombre.max' => 'El nombre no puede superar los 50 caracteres.',
            'apellidos.required' => 'Introduce tus apellidos.',
            'apellidos.max' => 'Los apellidos no pueden superar los 100 caracteres.',
            'email.required' => 'Introduce tu correo electrónico.',
            'email.email' => 'Introduce un correo electrónico válido.',
            'email.max' => 'El correo electrónico no puede superar los 150 caracteres.',
            'email.unique' => 'No se ha podido registrar este correo electrónico.',
            'telefono.max' => 'El teléfono no puede superar los 20 caracteres.',
            'password.required' => 'Introduce una contraseña.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.max' => 'La contraseña no puede superar los 72 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        // Obtener el rol correspondiente a los propietarios
        $rol = Rol::where('nombre', 'Dueño')->firstOrFail();

        // Crear el nuevo usuario
        $usuario = new Usuario([
            'nombre' => $datos['nombre'],
            'apellidos' => $datos['apellidos'],
            'email' => $datos['email'],
            'telefono' => $datos['telefono'] ?? null,
            'contrasena' => $datos['password'],
        ]);

        // Asignar el rol y activar la cuenta desde el servidor
        $usuario->rol()->associate($rol);
        $usuario->activo = true;

        // Guardar el usuario en la base de datos
        try {
            $usuario->save();

        } catch (UniqueConstraintViolationException $exception) {

            throw ValidationException::withMessages([
                'email' => 'No se ha podido registrar este correo electrónico.',
            ]);
        }

        // Confirmar el registro y redirigir al inicio de sesión
        return redirect()
            ->route('login')
            ->with(
                'success',
                'Tu cuenta se ha creado correctamente. Ya puedes iniciar sesión.'
            );
    }

    // Cerrar la sesión del usuario autenticado
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        // Invalidar la sesión anterior
        $request->session()->invalidate();

        // Generar un nuevo token de protección CSRF
        $request->session()->regenerateToken();

        return redirect()
            ->route('inicio')
            ->with('success', 'Has cerrado sesión correctamente.');
    }
}