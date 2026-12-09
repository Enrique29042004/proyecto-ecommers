<?php

namespace Database\Factories;

use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Fábrica del modelo Usuario (reemplaza a UserFactory de Laravel).
 * La contraseña se guarda en claro aquí porque el cast "hashed" del modelo la encripta.
 *
 * @extends Factory<Usuario>
 */
class UsuarioFactory extends Factory
{
    protected $model = Usuario::class;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'username' => fake()->unique()->userName(),
            'email' => fake()->unique()->safeEmail(),
            'password' => 'Password123',
            'role' => Usuario::CLIENTE,
        ];
    }

    public function administrador(): static
    {
        return $this->state(fn () => ['role' => Usuario::ADMINISTRADOR]);
    }

    public function gerente(): static
    {
        return $this->state(fn () => ['role' => Usuario::GERENTE]);
    }

    public function cliente(): static
    {
        return $this->state(fn () => ['role' => Usuario::CLIENTE]);
    }
}
