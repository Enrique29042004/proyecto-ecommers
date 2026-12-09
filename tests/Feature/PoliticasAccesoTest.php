<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Usuario;
use App\Models\Venta;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Pruebas de autorización por rol (Policies): acceso permitido y denegado (403). */
class PoliticasAccesoTest extends TestCase
{
    use RefreshDatabase;

    public function test_cliente_no_puede_entrar_al_dashboard_de_administrador(): void
    {
        $cliente = Usuario::factory()->create();

        $this->actingAs($cliente)->get('/admin/dashboard')->assertStatus(403);
    }

    public function test_administrador_puede_entrar_al_dashboard(): void
    {
        $admin = Usuario::factory()->administrador()->create();

        $this->actingAs($admin)->get('/admin/dashboard')->assertStatus(200);
    }

    public function test_gerente_no_puede_publicar_productos(): void
    {
        $gerente = Usuario::factory()->gerente()->create();

        $this->actingAs($gerente)->get('/productos/create')->assertStatus(403);
    }

    public function test_gerente_no_puede_editar_a_otro_gerente(): void
    {
        $gerente = Usuario::factory()->gerente()->create();
        $otroGerente = Usuario::factory()->gerente()->create();

        $this->actingAs($gerente)->get(route('usuarios.edit', $otroGerente))->assertStatus(403);
    }

    public function test_ticket_privado_solo_lo_ve_quien_participa_en_la_venta(): void
    {
        Storage::fake('privado');
        Storage::disk('privado')->put('tickets/ticket.pdf', 'contenido de prueba');

        $vendedor = Usuario::factory()->create();
        $comprador = Usuario::factory()->create();
        $ajeno = Usuario::factory()->create();

        $categoria = Categoria::create(['nombre' => 'Hogar']);
        $producto = Producto::create([
            'usuario_id' => $vendedor->id,
            'nombre' => 'Lampara',
            'descripcion' => 'Lampara de escritorio',
            'precio' => 200,
            'stock' => 5,
        ]);
        $producto->categorias()->attach($categoria->id);

        $venta = Venta::create([
            'producto_id' => $producto->id,
            'comprador_id' => $comprador->id,
            'cantidad' => 1,
            'total' => 200,
            'ticket_path' => 'tickets/ticket.pdf',
        ]);

        $this->actingAs($comprador)->get(route('ventas.ticket', $venta))->assertStatus(200);
        $this->actingAs($ajeno)->get(route('ventas.ticket', $venta))->assertStatus(403);
    }
}
