<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Clinica;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\Usuario;
use Database\Seeders\RolSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ModeloDatosTest extends TestCase
{
    // Preparar una base de datos independiente para las pruebas.
    protected function setUp(): void
    {
        parent::setUp();

        // Comprobar que no se utiliza la base de datos habitual.
        $this->assertSame('sqlite', config('database.default'));

        $this->assertSame(
            ':memory:',
            DB::connection()->getDatabaseName()
        );

        // Ejecutar las migraciones y cargar los roles.
        $this->artisan('migrate')->assertExitCode(0);

        $this->seed(RolSeeder::class);
    }

    // Comprobar que cada clínica tiene productos y pedidos independientes.
    public function test_productos_y_pedidos_pertenecen_a_su_clinica(): void
    {
        $clinicaA = Clinica::create([
            'nombre' => 'Clínica A',
            'direccion' => 'Dirección de prueba A',
        ]);

        $clinicaB = Clinica::create([
            'nombre' => 'Clínica B',
            'direccion' => 'Dirección de prueba B',
        ]);

        $categoria = Categoria::create([
            'nombre' => 'Alimentación',
        ]);

        // Crear un producto para cada clínica.
        $productoA = $clinicaA->productos()->create([
            'id_categoria' => $categoria->id_categoria,
            'nombre' => 'Pienso',
            'precio' => 15,
            'stock' => 20,
        ]);

        $productoB = $clinicaB->productos()->create([
            'id_categoria' => $categoria->id_categoria,
            'nombre' => 'Pienso',
            'precio' => 18,
            'stock' => 5,
        ]);

        // Comprobar las relaciones de los productos.
        $this->assertTrue($productoA->clinica->is($clinicaA));
        $this->assertTrue($productoB->clinica->is($clinicaB));

        $this->assertCount(1, $clinicaA->productos);
        $this->assertCount(1, $clinicaB->productos);

        $this->assertFalse(
            $clinicaA->productos->contains($productoB)
        );

        // Crear un propietario y un pedido en cada clínica.
        $usuario = Usuario::factory()->create();

        $pedidoA = new Pedido();

        $pedidoA->usuario()->associate($usuario);
        $pedidoA->clinica()->associate($clinicaA);
        $pedidoA->total = 15;
        $pedidoA->save();

        $pedidoB = new Pedido();

        $pedidoB->usuario()->associate($usuario);
        $pedidoB->clinica()->associate($clinicaB);
        $pedidoB->total = 18;
        $pedidoB->save();

        // Comprobar las relaciones de los pedidos.
        $this->assertTrue($pedidoA->clinica->is($clinicaA));
        $this->assertTrue($pedidoB->clinica->is($clinicaB));

        $this->assertCount(1, $clinicaA->pedidos);
        $this->assertCount(1, $clinicaB->pedidos);

        $this->assertFalse(
            $clinicaA->pedidos->contains($pedidoB)
        );

        $this->assertCount(2, $usuario->pedidos);
    }

    // Impedir que un producto pertenezca a una clínica inexistente.
    public function test_producto_no_admite_clinica_inexistente(): void
    {
        $categoria = Categoria::create([
            'nombre' => 'Alimentación',
        ]);

        $producto = new Producto([
            'id_categoria' => $categoria->id_categoria,
            'nombre' => 'Producto de prueba',
            'precio' => 10,
            'stock' => 5,
        ]);

        $producto->id_clinica = 999999;

        $this->expectException(QueryException::class);

        $producto->save();
    }

    // Impedir que un pedido pertenezca a una clínica inexistente.
    public function test_pedido_no_admite_clinica_inexistente(): void
    {
        $usuario = Usuario::factory()->create();

        $pedido = new Pedido();

        $pedido->usuario()->associate($usuario);
        $pedido->id_clinica = 999999;
        $pedido->total = 10;

        $this->expectException(QueryException::class);

        $pedido->save();
    }

    // Comprobar que la fotografía del usuario es opcional.
    public function test_fotografia_de_usuario_opcional(): void
    {
        $usuario = Usuario::factory()->create();

        // El usuario puede existir sin fotografía.
        $this->assertNull($usuario->refresh()->fotografia);

        // Almacenar la ruta de una fotografía de prueba.
        $usuario->fotografia = 'perfiles/prueba.webp';

        $usuario->save();

        $this->assertSame(
            'perfiles/prueba.webp',
            $usuario->refresh()->fotografia
        );

        // El usuario puede eliminar su fotografía.
        $usuario->fotografia = null;

        $usuario->save();

        $this->assertNull($usuario->refresh()->fotografia);
    }
}