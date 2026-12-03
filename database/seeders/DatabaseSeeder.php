<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Orden importa: usuarios -> categorías -> productos -> ventas. */
    public function run(): void
    {
        $this->call([
            UsuarioSeeder::class,
            CategoriaSeeder::class,
            ProductoSeeder::class,
            VentaSeeder::class,
        ]);
    }
}
