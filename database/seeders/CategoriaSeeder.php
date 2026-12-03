<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            'Electrónica' => 'Dispositivos y accesorios electrónicos',
            'Hogar' => 'Artículos para el hogar',
            'Ropa' => 'Prendas de vestir y accesorios',
            'Deportes' => 'Equipo y ropa deportiva',
            'Libros' => 'Libros y material de lectura',
            'Juguetes' => 'Juguetes y juegos',
        ];

        foreach ($categorias as $nombre => $descripcion) {
            Categoria::create(['nombre' => $nombre, 'descripcion' => $descripcion]);
        }
    }
}
