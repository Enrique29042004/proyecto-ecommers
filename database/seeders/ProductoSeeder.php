<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $categoriaIds = Categoria::pluck('id');
        $vendedores = Usuario::where('username', 'like', 'vendedor%')->get();

        foreach ($vendedores as $vendedor) {
            // Cada vendedor: 3 productos (mínimo requerido)
            foreach (range(1, 3) as $n) {
                $producto = Producto::create([
                    'usuario_id' => $vendedor->id,
                    'nombre' => ucfirst(fake()->words(2, true)) . " #{$vendedor->id}{$n}",
                    'descripcion' => fake()->sentence(12),
                    'precio' => fake()->randomFloat(2, 50, 5000),
                    'stock' => fake()->numberBetween(5, 50),
                ]);

                // Cada producto: al menos 1 categoría (1 a 2 al azar)
                $producto->categorias()->attach(
                    $categoriaIds->random(fake()->numberBetween(1, 2))->all()
                );
            }
        }
    }
}
