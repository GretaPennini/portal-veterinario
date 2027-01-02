<?php

namespace Tests\Feature;

use App\Models\Rol;
use App\Models\Usuario;
use App\Services\PreferenciasNotificaciones;
use Database\Seeders\RolSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PerfilUsuarioTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolSeeder::class);
    }

    //Crea un propietario para realizar las pruebas.
    private function crearUsuario(): Usuario
    {
        $rol = Rol::where('nombre', 'Dueño')->firstOrFail();

        return Usuario::factory()->create([
            'id_rol' => $rol->id_rol,
            'activo' => true,
        ]);
    }

    //Comprueba que un visitante no puede acceder al perfil.
    public function test_visitante_no_puede_acceder_al_perfil(): void
    {
        $this->get(route('perfil'))
            ->assertRedirect(route('login'));
    }

    //Comprueba que el usuario puede acceder a su perfil.
    public function test_usuario_puede_consultar_su_perfil(): void
    {
        $usuario = $this->crearUsuario();

        $this->actingAs($usuario)
            ->get(route('perfil'))
            ->assertOk()
            ->assertViewIs('perfil.index');
    }

    //Comprueba la modificación de los datos personales.
    public function test_usuario_puede_actualizar_sus_datos(): void
    {
        $usuario = $this->crearUsuario();

        $this->actingAs($usuario)
            ->patch(route('perfil.datos'), [
                'nombre' => 'Mari',
                'apellidos' => 'Pruebas',
                'email' => $usuario->email,
                'telefono' => '600123456',
                'direccion' => 'Dirección de prueba',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('perfil'));

        $this->assertDatabaseHas('usuarios', [
            'id_usuario' => $usuario->id_usuario,
            'nombre' => 'Mari',
            'apellidos' => 'Pruebas',
            'telefono' => '600123456',
        ]);
    }

    //Comprueba que no se puede utilizar el correo de otro usuario.
    public function test_no_se_permite_un_correo_duplicado(): void
    {
        $usuario = $this->crearUsuario();
        $otroUsuario = $this->crearUsuario();

        $this->actingAs($usuario)
            ->patch(route('perfil.datos'), [
                'nombre' => $usuario->nombre,
                'apellidos' => $usuario->apellidos,
                'email' => $otroUsuario->email,
                'current_password' => 'password',
            ])
            ->assertSessionHasErrors(['email'], null, 'datos');

        $this->assertEquals(
            $usuario->email,
            $usuario->fresh()->email
        );
    }

    //Comprueba que el usuario puede cambiar su contraseña.
    public function test_usuario_puede_cambiar_su_contrasena(): void
    {
        $usuario = $this->crearUsuario();

        $this->actingAs($usuario)
            ->patch(route('perfil.contrasena'), [
                'current_password' => 'password',
                'password' => 'NuevaClave123!',
                'password_confirmation' => 'NuevaClave123!',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('perfil'));

        $this->assertTrue(
            Hash::check(
                'NuevaClave123!',
                $usuario->fresh()->contrasena
            )
        );
    }

    //Comprueba que se exige la contraseña actual correcta.
    public function test_contrasena_actual_incorrecta(): void
    {
        $usuario = $this->crearUsuario();

        $this->actingAs($usuario)
            ->patch(route('perfil.contrasena'), [
                'current_password' => 'incorrecta',
                'password' => 'NuevaClave123!',
                'password_confirmation' => 'NuevaClave123!',
            ])
            ->assertSessionHasErrors(
                ['current_password'],
                null,
                'contrasena'
            );

        $this->assertTrue(
            Hash::check(
                'password',
                $usuario->fresh()->contrasena
            )
        );
    }

    //Comprueba la subida y eliminación de una fotografía.
    public function test_usuario_puede_gestionar_su_fotografia(): void
    {
        Storage::fake('local');

        $usuario = $this->crearUsuario();

        // Imagen PNG de prueba sin necesidad de la extensión GD.
        $imagen = UploadedFile::fake()->createWithContent(
            'avatar.png',
            base64_decode(
                'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jRZkAAAAASUVORK5CYII='
            )
        );

        $this->actingAs($usuario)
            ->post(route('perfil.fotografia.actualizar'), [
                'fotografia' => $imagen,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('perfil'));

        $ruta = $usuario->fresh()->fotografia;

        $this->assertNotNull($ruta);

        Storage::disk('local')->assertExists($ruta);

        $this->get(route('perfil.fotografia'))
            ->assertOk();

        $this->delete(route('perfil.fotografia.eliminar'))
            ->assertRedirect(route('perfil'));

        Storage::disk('local')->assertMissing($ruta);

        $this->assertNull($usuario->fresh()->fotografia);
    }

    //Comprueba los recordatorios predeterminados.
    public function test_preferencias_de_notificaciones_predeterminadas(): void
    {
        $usuario = $this->crearUsuario();

        $servicio = app(PreferenciasNotificaciones::class);

        $preferencias = $servicio->obtener($usuario);

        foreach ($preferencias['recordatorios'] as $recordatorio) {

            $this->assertFalse($recordatorio[360]);
            $this->assertTrue($recordatorio[168]);
            $this->assertFalse($recordatorio[72]);
            $this->assertFalse($recordatorio[48]);
            $this->assertTrue($recordatorio[24]);
        }

        foreach ($preferencias['inmediatas'] as $activa) {

            $this->assertTrue($activa);
        }
    }

    //Comprueba que las preferencias se guardan correctamente.
    public function test_usuario_puede_personalizar_sus_notificaciones(): void
    {
        $usuario = $this->crearUsuario();

        $this->actingAs($usuario)
            ->patch(route('perfil.notificaciones'), [
                'recordatorios' => [
                    'citas' => [168, 72, 24],
                    'vacunas' => [360, 168],
                ],
                'inmediatas' => [
                    'pedidos',
                    'comunicaciones_veterinario',
                ],
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(
                route('perfil', ['seccion' => 'notificaciones'])
            );

        $preferencias = app(PreferenciasNotificaciones::class)
            ->obtener($usuario);

        $this->assertTrue(
            $preferencias['recordatorios']['citas'][72]
        );

        $this->assertTrue(
            $preferencias['recordatorios']['vacunas'][360]
        );

        $this->assertFalse(
            $preferencias['recordatorios']['vacunas'][24]
        );

        $this->assertTrue(
            $preferencias['inmediatas']['pedidos']
        );

        $this->assertFalse(
            $preferencias['inmediatas']['permisos_clinicas']
        );
    }

    //Comprueba que se pueden desactivar todos los avisos opcionales.
    public function test_usuario_puede_desactivar_sus_notificaciones(): void
    {
        $usuario = $this->crearUsuario();

        $this->actingAs($usuario)
            ->patch(route('perfil.notificaciones'), [])
            ->assertSessionHasNoErrors();

        $preferencias = app(PreferenciasNotificaciones::class)
            ->obtener($usuario);

        foreach ($preferencias['recordatorios'] as $recordatorio) {

            foreach ($recordatorio as $activo) {

                $this->assertFalse($activo);
            }
        }

        foreach ($preferencias['inmediatas'] as $activo) {

            $this->assertFalse($activo);
        }
    }

    //Comprueba que las preferencias son independientes entre usuarios.
    public function test_preferencias_independientes_entre_usuarios(): void
    {
        $usuario = $this->crearUsuario();
        $otroUsuario = $this->crearUsuario();

        $this->actingAs($usuario)
            ->patch(route('perfil.notificaciones'), [
                'id_usuario' => $otroUsuario->id_usuario,
                'recordatorios' => [
                    'citas' => [72],
                ],
            ])
            ->assertSessionHasNoErrors();

        $servicio = app(PreferenciasNotificaciones::class);

        $preferencias = $servicio->obtener($usuario);
        $preferenciasOtro = $servicio->obtener($otroUsuario);

        $this->assertTrue(
            $preferencias['recordatorios']['citas'][72]
        );

        $this->assertFalse(
            $preferenciasOtro['recordatorios']['citas'][72]
        );

        $this->assertTrue(
            $preferenciasOtro['recordatorios']['citas'][168]
        );

        $this->assertDatabaseMissing('preferencias_notificaciones', [
            'id_usuario' => $otroUsuario->id_usuario,
        ]);
    }

    //Comprueba que se rechazan opciones de notificación no permitidas.
    public function test_preferencias_de_notificaciones_invalidas(): void
    {
        $usuario = $this->crearUsuario();

        $this->actingAs($usuario)
            ->patch(route('perfil.notificaciones'), [
                'recordatorios' => [
                    'citas' => [999],
                ],
                'inmediatas' => [
                    'tipo_inexistente',
                ],
            ])
            ->assertSessionHasErrors(
                [
                    'recordatorios.citas.0',
                    'inmediatas.0',
                ],
                null,
                'notificaciones'
            );

        $this->assertDatabaseMissing('preferencias_notificaciones', [
            'id_usuario' => $usuario->id_usuario,
        ]);
    }
}