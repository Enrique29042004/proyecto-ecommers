<?php

namespace Database\Seeders;

use App\Models\Producto;
use App\Models\Usuario;
use App\Models\Venta;
use Illuminate\Database\Seeder;

class VentaSeeder extends Seeder
{
    public function run(): void
    {
        $compradores = Usuario::where('username', 'like', 'comprador%')->get();
        $productos = Producto::all();
        $gerente = Usuario::where('username', 'gerente1')->first();

        // Cada comprador hace entre 2 y 4 compras de productos ajenos
        foreach ($compradores as $comprador) {
            $elegibles = $productos->where('usuario_id', '!=', $comprador->id);

            foreach ($elegibles->random(fake()->numberBetween(2, 4)) as $producto) {
                $cantidad = fake()->numberBetween(1, 3);
                $validada = fake()->boolean(60);

                Venta::create([
                    'producto_id' => $producto->id,
                    'comprador_id' => $comprador->id,
                    'cantidad' => $cantidad,
                    'total' => $producto->precio * $cantidad,
                    'estado' => $validada ? Venta::VALIDADA : Venta::PENDIENTE,
                    'validada_por' => $validada ? $gerente->id : null,
                    'validada_en' => $validada ? now() : null,
                ]);
            }
        }
    }
}
