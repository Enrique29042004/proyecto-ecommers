<?php

namespace Database\Seeders;

use App\Models\Usuario;
use Illuminate\Database\Seeder;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        // 1 administrador: usuario "admin", contraseña "nimda"
        Usuario::create([
            'name' => 'Administrador General',
            'username' => 'admin',
            'email' => 'admin@tienda.test',
            'password' => 'nimda',
            'role' => Usuario::ADMINISTRADOR,
        ]);

        // 2 gerentes
        foreach ([1, 2] as $i) {
            Usuario::create([
                'name' => "Gerente $i",
                'username' => "gerente$i",
                'email' => "gerente$i@tienda.test",
                'password' => 'Password123',
                'role' => Usuario::GERENTE,
            ]);
        }

        // 6 vendedores (clientes que publicarán productos)
        foreach (range(1, 6) as $i) {
            Usuario::create([
                'name' => fake()->name(),
                'username' => "vendedor$i",
                'email' => "vendedor$i@tienda.test",
                'password' => 'Password123',
                'role' => Usuario::CLIENTE,
            ]);
        }

        // 10 compradores (clientes que comprarán)
        foreach (range(1, 10) as $i) {
            Usuario::create([
                'name' => fake()->name(),
                'username' => "comprador$i",
                'email' => "comprador$i@tienda.test",
                'password' => 'Password123',
                'role' => Usuario::CLIENTE,
            ]);
        }
    }
}
