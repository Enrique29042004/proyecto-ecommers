<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\ProductoImagen;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Pruebas del CRUD de productos: acceso, alta con imágenes y validaciones. */
class ProductoTest extends TestCase
{
    use RefreshDatabase;

    public function test_usuario_autenticado_puede_ver_el_catalogo(): void
    {
        $usuario = Usuario::factory()->create();

        $this->actingAs($usuario)->get('/productos')->assertStatus(200);
    }

    public function test_cliente_registra_un_producto_en_la_base_de_datos(): void
    {
        Storage::fake('public');
        $vendedor = Usuario::factory()->create();
        $categoria = Categoria::create(['nombre' => 'Electrónica', 'descripcion' => 'Dispositivos']);

        $response = $this->actingAs($vendedor)->post('/productos', [
            'nombre' => 'Teclado mecanico',
            'descripcion' => 'Teclado mecánico con luces y switches azules',
            'precio' => 500,
            'stock' => 10,
            'categorias' => [$categoria->id],
            'imagenes' => [UploadedFile::fake()->image('teclado.jpg', 300, 300)],
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('productos', [
            'nombre' => 'Teclado mecanico',
            'usuario_id' => $vendedor->id,
        ]);
        $this->assertDatabaseCount('producto_imagenes', 1);
        Storage::disk('public')->assertExists(ProductoImagen::first()->ruta);
    }

    public function test_producto_con_datos_invalidos_no_se_guarda(): void
    {
        $vendedor = Usuario::factory()->create();

        $response = $this->actingAs($vendedor)->post('/productos', [
            'nombre' => '',
            'descripcion' => 'corta',
            'precio' => -5,
            'stock' => 3,
        ]);

        $response->assertSessionHasErrors(['nombre', 'descripcion', 'precio', 'categorias', 'imagenes']);
        $this->assertDatabaseCount('productos', 0);
    }
}
