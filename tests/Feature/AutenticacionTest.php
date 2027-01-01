<?php

namespace Tests\Feature;

use App\Models\Rol;
use App\Models\Usuario;
use Database\Seeders\RolSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AutenticacionTest extends TestCase
{
    // Preparar una base de datos independiente para cada prueba
    protected function setUp(): void
    {
        parent::setUp();

        // Comprobar que se utiliza exclusivamente SQLite en memoria
        $this->assertSame('sqlite', config('database.default'));

        $this->assertSame(
            ':memory:',
            DB::connection()->getDatabaseName()
        );

        // Crear las tablas temporales y los roles iniciales
        $this->artisan('migrate')->assertExitCode(0);

        $this->seed(RolSeeder::class);
    }

    // Comprobar que un visitante puede acceder a los formularios
    public function test_visitante_puede_acceder_a_los_formularios(): void
    {
        $this->get(route('login'))->assertOk();

        $this->get(route('registro'))->assertOk();
    }

    // Comprobar el registro de un nuevo propietario
    public function test_registro_de_propietario(): void
    {
        $respuesta = $this->post(route('registro.procesar'), [
            'nombre' => 'Usuario',
            'apellidos' => 'Pruebas',
            'email' => 'usuario@example.com',
            'telefono' => '600000000',
            'password' => 'PasswordPrueba123',
            'password_confirmation' => 'PasswordPrueba123',
        ]);

        $respuesta->assertRedirect(route('login'));

        $respuesta->assertSessionHas('success');

        $usuario = Usuario::where(
            'email',
            'usuario@example.com'
        )->firstOrFail();

        // Comprobar el rol y el estado de la cuenta
        $this->assertSame('Dueño', $usuario->rol->nombre);

        $this->assertTrue($usuario->activo);

        // Comprobar que la contraseña no se almacena en texto plano
        $this->assertNotSame(
            'PasswordPrueba123',
            $usuario->contrasena
        );

        $this->assertTrue(
            Hash::check('PasswordPrueba123', $usuario->contrasena)
        );

        $this->assertGuest();
    }

    // Comprobar que el usuario no puede asignarse un rol administrativo
    public function test_registro_no_permite_elegir_el_rol(): void
    {
        $administrador = Rol::where(
            'nombre',
            'Administrador'
        )->firstOrFail();

        $this->post(route('registro.procesar'), [
            'nombre' => 'Usuario',
            'apellidos' => 'Pruebas',
            'email' => 'usuario@example.com',
            'password' => 'PasswordPrueba123',
            'password_confirmation' => 'PasswordPrueba123',
            'id_rol' => $administrador->id_rol,
        ])->assertRedirect(route('login'));

        $usuario = Usuario::where(
            'email',
            'usuario@example.com'
        )->firstOrFail();

        $this->assertSame('Dueño', $usuario->rol->nombre);
    }

    // Comprobar la validación del formulario de registro
    public function test_registro_con_datos_incorrectos(): void
    {
        $this->from(route('registro'))
            ->post(route('registro.procesar'), [
                'nombre' => '',
                'apellidos' => '',
                'email' => 'correo-invalido',
                'password' => '123',
                'password_confirmation' => '456',
            ])
            ->assertRedirect(route('registro'))
            ->assertSessionHasErrors([
                'nombre',
                'apellidos',
                'email',
                'password',
            ]);

        $this->assertDatabaseCount('usuarios', 0);
    }

    // Comprobar que no se permiten correos duplicados
    public function test_registro_con_correo_duplicado(): void
    {
        $usuario = Usuario::factory()->create();

        $this->from(route('registro'))
            ->post(route('registro.procesar'), [
                'nombre' => 'Usuario',
                'apellidos' => 'Duplicado',
                'email' => $usuario->email,
                'password' => 'PasswordPrueba123',
                'password_confirmation' => 'PasswordPrueba123',
            ])
            ->assertRedirect(route('registro'))
            ->assertSessionHasErrors('email');

        $this->assertDatabaseCount('usuarios', 1);
    }

    // Comprobar el inicio de sesión con credenciales correctas
    public function test_inicio_de_sesion_correcto(): void
    {
        $usuario = Usuario::factory()->create();

        $this->post(route('login.procesar'), [
            'email' => $usuario->email,
            'password' => 'password',
        ])->assertRedirect(route('inicio'));

        $this->assertAuthenticatedAs($usuario);

        $this->get(route('inicio'))->assertOk();

        $this->assertAuthenticatedAs($usuario);
    }

    // Comprobar el rechazo de credenciales incorrectas
    public function test_inicio_de_sesion_incorrecto(): void
    {
        $usuario = Usuario::factory()->create();

        $this->from(route('login'))
            ->post(route('login.procesar'), [
                'email' => $usuario->email,
                'password' => 'incorrecta',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    // Comprobar que las cuentas desactivadas no pueden iniciar sesión
    public function test_cuenta_desactivada_no_puede_iniciar_sesion(): void
    {
        $usuario = Usuario::factory()->create([
            'activo' => false,
        ]);

        $this->from(route('login'))
            ->post(route('login.procesar'), [
                'email' => $usuario->email,
                'password' => 'password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    // Comprobar la expulsión de un usuario autenticado cuya cuenta se desactiva
    public function test_desactivar_una_cuenta_impide_continuar_la_sesion(): void
    {
        $usuario = Usuario::factory()->create();

        // Autenticar al usuario
        $this->actingAs($usuario);

        // Desactivar su cuenta
        $usuario->activo = false;
        $usuario->save();

        $this->get(route('inicio'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('error');

        $this->assertGuest();
    }

    // Comprobar la limitación de intentos fallidos
    public function test_limite_de_intentos_de_inicio_de_sesion(): void
    {
        $usuario = Usuario::factory()->create();

        // Realizar cinco intentos incorrectos
        for ($intento = 0; $intento < 5; $intento++) {

            $this->from(route('login'))
                ->post(route('login.procesar'), [
                    'email' => $usuario->email,
                    'password' => 'incorrecta',
                ])
                ->assertSessionHasErrors('email');

        }

        // Intentar acceder con la contraseña correcta durante el bloqueo
        $this->from(route('login'))
            ->post(route('login.procesar'), [
                'email' => $usuario->email,
                'password' => 'password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertStringContainsString(
            'Demasiados intentos',
            session('errors')->first('email')
        );

        $this->assertGuest();
    }

    // Comprobar la opción Recordarme
    public function test_recordar_sesion(): void
    {
        $usuario = Usuario::factory()->create();

        $this->post(route('login.procesar'), [
            'email' => $usuario->email,
            'password' => 'password',
            'remember' => '1',
        ])->assertRedirect(route('inicio'));

        $this->assertAuthenticatedAs($usuario);

        // Comprobar que Laravel ha generado el token
        $this->assertNotEmpty(
            $usuario->fresh()->remember_token
        );
    }

    // Comprobar el cierre de sesión
    public function test_cierre_de_sesion(): void
    {
        $usuario = Usuario::factory()->create();

        $this->actingAs($usuario)
            ->post(route('logout'))
            ->assertRedirect(route('inicio'))
            ->assertSessionHas('success');

        $this->assertGuest();
    }

    // Comprobar que un usuario autenticado no vuelve al login o registro
    public function test_usuario_autenticado_no_accede_a_formularios_de_acceso(): void
    {
        $usuario = Usuario::factory()->create();

        $this->actingAs($usuario)
            ->get(route('login'))
            ->assertRedirect(route('inicio'));

        $this->get(route('registro'))
            ->assertRedirect(route('inicio'));
    }

    // Comprobar que un visitante no puede ejecutar el cierre de sesión
    public function test_visitante_no_puede_cerrar_sesion(): void
    {
        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}