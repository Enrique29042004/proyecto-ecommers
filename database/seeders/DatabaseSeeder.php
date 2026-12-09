<?php

namespace Database\Seeders;

use App\Models\Usuario;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Orden importa: usuarios -> categorías -> productos -> ventas. */
    public function run(): void
    {
        // Si ya hay datos (p. ej. en un redeploy), no se vuelve a sembrar
        if (Usuario::exists()) {
            return;
        }

        $this->call([
            UsuarioSeeder::class,
            CategoriaSeeder::class,
            ProductoSeeder::class,
            VentaSeeder::class,
        ]);
    }
}
