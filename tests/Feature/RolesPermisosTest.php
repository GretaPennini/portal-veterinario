<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Cita;
use App\Models\Clinica;
use App\Models\Especie;
use App\Models\HistorialClinico;
use App\Models\Mascota;
use App\Models\Notificacion;
use App\Models\Pedido;
use App\Models\PermisoClinica;
use App\Models\PersonalClinica;
use App\Models\Producto;
use App\Models\Raza;
use App\Models\Rol;
use App\Models\Usuario;
use App\Models\Veterinario;
use Database\Seeders\RolSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class RolesPermisosTest extends TestCase
{
    // Preparar una base de datos independiente para las pruebas
    protected function setUp(): void
    {
        parent::setUp();

        $this->assertSame('sqlite', config('database.default'));
        $this->assertSame(':memory:', DB::connection()->getDatabaseName());

        $this->artisan('migrate')->assertExitCode(0);

        $this->seed(RolSeeder::class);
    }

    // Crear un usuario de pruebas con un rol determinado
    private function crearUsuario(string $nombreRol): Usuario
    {
        $rol = Rol::where('nombre', $nombreRol)->firstOrFail();

        return Usuario::factory()->create([
            'id_rol' => $rol->id_rol,
            'activo' => true,
        ]);
    }

    // Crear una clínica de pruebas
    private function crearClinica(string $nombre): Clinica
    {
        return Clinica::forceCreate([
            'nombre' => $nombre,
            'direccion' => 'Dirección de pruebas',
            'activo' => true,
        ]);
    }

    // Crear una mascota asociada a su propietario
    private function crearMascota(Usuario $propietario): Mascota
    {
        $especie = Especie::firstOrCreate([
            'nombre' => 'Gato',
        ]);

        $raza = Raza::forceCreate([
            'id_especie' => $especie->id_especie,
            'nombre' => 'Raza de prueba ' . uniqid(),
        ]);

        return Mascota::forceCreate([
            'id_usuario' => $propietario->id_usuario,
            'id_raza' => $raza->id_raza,
            'nombre' => 'Vega',
            'activo' => true,
        ]);
    }

    // Asociar un veterinario a una clínica
    private function crearVeterinario(
        Usuario $usuario,
        Clinica $clinica
    ): Veterinario {
        return Veterinario::forceCreate([
            'id_usuario' => $usuario->id_usuario,
            'id_clinica' => $clinica->id_clinica,
            'numero_colegiado' => uniqid(),
            'activo' => true,
        ]);
    }

    // Comprobar la redirección y el acceso a los paneles de cada rol
    public function test_acceso_a_paneles_segun_rol(): void
    {
        $paneles = [
            'Administrador' => 'panel.administrador',
            'Dueño' => 'panel.propietario',
            'Veterinario' => 'panel.veterinario',
            'Personal de clínica' => 'panel.personal',
        ];

        foreach ($paneles as $nombreRol => $panelPermitido) {

            $usuario = $this->crearUsuario($nombreRol);

            $this->actingAs($usuario)
                ->get(route('panel'))
                ->assertRedirect(route($panelPermitido));

            foreach ($paneles as $panel) {

                $respuesta = $this->get(route($panel));

                if ($panel === $panelPermitido) {
                    $respuesta->assertOk();
                } else {
                    $respuesta->assertForbidden();
                }
            }
        }
    }

    // Los visitantes no pueden acceder a los paneles privados
    public function test_visitante_no_puede_acceder_a_paneles(): void
    {
        $paneles = [
            'panel',
            'panel.administrador',
            'panel.propietario',
            'panel.veterinario',
            'panel.personal',
        ];

        foreach ($paneles as $panel) {
            $this->get(route($panel))
                ->assertRedirect(route('login'));
        }
    }

    // Comprobar los permisos generales asignados a cada rol
    public function test_permisos_generales_de_los_cuatro_roles(): void
    {
        $permisosEsperados = [
            'Administrador' => [true, true, false, false, true],
            'Dueño' => [false, false, true, false, true],
            'Veterinario' => [false, false, true, true, true],
            'Personal de clínica' => [false, true, false, false, true],
        ];

        $permisos = [
            'gestionar-usuarios-roles',
            'gestionar-tienda',
            'consultar-historial-clinico',
            'actualizar-historial-clinico',
            'gestionar-perfil',
        ];

        foreach ($permisosEsperados as $rol => $resultados) {

            $usuario = $this->crearUsuario($rol);
            $gate = Gate::forUser($usuario);

            foreach ($permisos as $indice => $permiso) {
                $this->assertSame(
                    $resultados[$indice],
                    $gate->allows($permiso),
                    "Permiso incorrecto: $rol - $permiso"
                );
            }
        }
    }

    // Los usuarios desactivados no disponen de permisos
    public function test_usuario_desactivado_no_tiene_permisos(): void
    {
        $usuario = $this->crearUsuario('Administrador');

        $usuario->activo = false;
        $usuario->save();

        foreach (array_keys(config('permisos')) as $permiso) {
            $this->assertFalse(
                Gate::forUser($usuario)->allows($permiso)
            );
        }
    }

    // Un propietario solo puede acceder a sus propias mascotas
    public function test_propietario_no_puede_acceder_a_mascotas_ajenas(): void
    {
        $propietario = $this->crearUsuario('Dueño');
        $otroPropietario = $this->crearUsuario('Dueño');

        $mascotaPropia = $this->crearMascota($propietario);
        $mascotaAjena = $this->crearMascota($otroPropietario);

        $gate = Gate::forUser($propietario);

        $this->assertTrue($gate->allows('view', $mascotaPropia));
        $this->assertTrue($gate->allows('update', $mascotaPropia));

        $this->assertFalse($gate->allows('view', $mascotaAjena));
        $this->assertFalse($gate->allows('update', $mascotaAjena));
        $this->assertFalse($gate->allows('delete', $mascotaAjena));
    }

    // El acceso sanitario depende de una autorización vigente
    public function test_acceso_clinico_requiere_autorizacion_vigente(): void
    {
        $propietario = $this->crearUsuario('Dueño');
        $usuarioVet = $this->crearUsuario('Veterinario');
        $administrador = $this->crearUsuario('Administrador');

        $mascota = $this->crearMascota($propietario);
        $clinica = $this->crearClinica('Clínica A');

        $veterinario = $this->crearVeterinario($usuarioVet, $clinica);

        $historial = HistorialClinico::forceCreate([
            'id_mascota' => $mascota->id_mascota,
            'id_clinica' => $clinica->id_clinica,
            'id_veterinario' => $veterinario->id_veterinario,
            'fecha' => now(),
        ]);

        $gate = Gate::forUser($usuarioVet);

        // Sin autorización
        $this->assertFalse($gate->allows('view', $mascota));
        $this->assertFalse($gate->allows('view', $historial));

        $permiso = PermisoClinica::forceCreate([
            'id_mascota' => $mascota->id_mascota,
            'id_clinica' => $clinica->id_clinica,
            'estado' => 'Pendiente',
        ]);

        // Solicitud pendiente
        $this->assertFalse($gate->allows('view', $historial));

        // El veterinario no puede autorizarse a sí mismo
        $this->assertFalse($gate->allows('autorizar', $permiso));

        // El propietario sí puede autorizar la solicitud
        $this->assertTrue(
            Gate::forUser($propietario)->allows('autorizar', $permiso)
        );

        $permiso->forceFill([
            'estado' => 'Autorizado',
            'otorgado_por' => $propietario->id_usuario,
            'fecha_autorizacion' => now()->subDay(),
            'fecha_caducidad' => now()->addDay(),
        ])->save();

        // Autorización vigente
        $this->assertTrue($gate->allows('view', $mascota));
        $this->assertTrue($gate->allows('view', $historial));
        $this->assertTrue($gate->allows('update', $historial));

        // El propietario puede consultar, pero no modificar el historial
        $this->assertTrue(
            Gate::forUser($propietario)->allows('view', $historial)
        );

        $this->assertFalse(
            Gate::forUser($propietario)->allows('update', $historial)
        );

        // El administrador tampoco puede consultar datos sanitarios
        $this->assertFalse(
            Gate::forUser($administrador)->allows('view', $historial)
        );

        // Autorización caducada
        $permiso->forceFill([
            'fecha_caducidad' => now()->subMinute(),
        ])->save();

        $this->assertFalse($gate->allows('view', $historial));

        // Autorización revocada
        $permiso->forceFill([
            'estado' => 'Revocado',
            'fecha_revocacion' => now(),
        ])->save();

        $this->assertFalse($gate->allows('view', $historial));
    }

    // Las clínicas solo pueden gestionar sus productos y pedidos
    public function test_aislamiento_de_tiendas_entre_clinicas(): void
    {
        $personal = $this->crearUsuario('Personal de clínica');
        $propietario = $this->crearUsuario('Dueño');
        $administrador = $this->crearUsuario('Administrador');

        $clinicaA = $this->crearClinica('Clínica A');
        $clinicaB = $this->crearClinica('Clínica B');

        PersonalClinica::forceCreate([
            'id_usuario' => $personal->id_usuario,
            'id_clinica' => $clinicaA->id_clinica,
            'cargo' => 'Recepción',
            'activo' => true,
        ]);

        $categoria = Categoria::forceCreate([
            'nombre' => 'Alimentación',
        ]);

        $productoA = Producto::forceCreate([
            'id_categoria' => $categoria->id_categoria,
            'id_clinica' => $clinicaA->id_clinica,
            'nombre' => 'Pienso A',
            'precio' => 20,
            'stock' => 10,
            'activo' => true,
        ]);

        $productoB = Producto::forceCreate([
            'id_categoria' => $categoria->id_categoria,
            'id_clinica' => $clinicaB->id_clinica,
            'nombre' => 'Pienso B',
            'precio' => 25,
            'stock' => 10,
            'activo' => true,
        ]);

        $pedidoB = Pedido::forceCreate([
            'id_usuario' => $propietario->id_usuario,
            'id_clinica' => $clinicaB->id_clinica,
            'total' => 25,
            'estado' => 'Pendiente',
        ]);

        $gatePersonal = Gate::forUser($personal);
        $gatePropietario = Gate::forUser($propietario);
        $gateAdministrador = Gate::forUser($administrador);

        // El personal solo gestiona su propia tienda
        $this->assertTrue($gatePersonal->allows('update', $productoA));
        $this->assertFalse($gatePersonal->allows('update', $productoB));
        $this->assertFalse($gatePersonal->allows('view', $pedidoB));

        // El administrador puede gestionar ambas tiendas
        $this->assertTrue($gateAdministrador->allows('update', $productoA));
        $this->assertTrue($gateAdministrador->allows('update', $productoB));

        // El propietario puede comprar en cualquier clínica activa
        $this->assertTrue(
            $gatePropietario->allows('create', [Pedido::class, $clinicaA])
        );

        $this->assertTrue(
            $gatePropietario->allows('create', [Pedido::class, $clinicaB])
        );

        $this->assertTrue($gatePropietario->allows('view', $pedidoB));
        $this->assertFalse($gatePropietario->allows('update', $productoA));

        // Comprar no genera autorizaciones sanitarias
        $this->assertSame(0, PermisoClinica::count());
    }

    // Un propietario puede solicitar cita sin compartir su historial
    public function test_solicitar_cita_no_requiere_autorizacion_clinica(): void
    {
        $propietario = $this->crearUsuario('Dueño');
        $otroPropietario = $this->crearUsuario('Dueño');

        $mascota = $this->crearMascota($propietario);
        $clinica = $this->crearClinica('Clínica B');

        $this->assertTrue(
            Gate::forUser($propietario)->allows(
                'create',
                [Cita::class, $mascota, $clinica]
            )
        );

        $this->assertFalse(
            Gate::forUser($otroPropietario)->allows(
                'create',
                [Cita::class, $mascota, $clinica]
            )
        );

        $this->assertSame(0, PermisoClinica::count());
    }

    // Cada usuario puede modificar únicamente su propio perfil
    public function test_proteccion_del_perfil_personal(): void
    {
        $usuario = $this->crearUsuario('Dueño');
        $otroUsuario = $this->crearUsuario('Dueño');
        $administrador = $this->crearUsuario('Administrador');

        $gate = Gate::forUser($usuario);

        $this->assertTrue($gate->allows('update', $usuario));
        $this->assertTrue($gate->allows('cambiarFotografia', $usuario));
        $this->assertTrue($gate->allows('cambiarContrasena', $usuario));

        $this->assertFalse($gate->allows('update', $otroUsuario));
        $this->assertFalse($gate->allows('cambiarFotografia', $otroUsuario));
        $this->assertFalse($gate->allows('cambiarContrasena', $otroUsuario));

        $this->assertTrue(
            Gate::forUser($administrador)->allows('administrar', $usuario)
        );

        $this->assertFalse(
            Gate::forUser($administrador)->allows('cambiarContrasena', $usuario)
        );
    }

    // Las notificaciones son privadas
    public function test_notificaciones_privadas_de_cada_usuario(): void
    {
        $usuario = $this->crearUsuario('Dueño');
        $otroUsuario = $this->crearUsuario('Dueño');
        $administrador = $this->crearUsuario('Administrador');

        $notificacion = Notificacion::forceCreate([
            'id_usuario' => $usuario->id_usuario,
            'tipo' => 'General',
            'titulo' => 'Notificación de prueba',
            'mensaje' => 'Mensaje de prueba',
            'leida' => false,
        ]);

        $this->assertTrue(
            Gate::forUser($usuario)->allows('view', $notificacion)
        );

        $this->assertTrue(
            Gate::forUser($usuario)->allows('marcarComoLeida', $notificacion)
        );

        $this->assertFalse(
            Gate::forUser($otroUsuario)->allows('view', $notificacion)
        );

        $this->assertFalse(
            Gate::forUser($administrador)->allows('view', $notificacion)
        );
    }
}