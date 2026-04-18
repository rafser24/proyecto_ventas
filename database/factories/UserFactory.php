<?php

namespace Database\Factories;

use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Factory  para App\Models\Usuario.
 * Tabla: usuarios | Login: campo 'usuario'.
 */
class UserFactory extends Factory
{
    protected $model = Usuario::class;

    public function definition(): array
    {
        return [
            'nombre'     => fake()->name(),
            'usuario'    => fake()->unique()->userName(),
            'correo'     => fake()->unique()->safeEmail(),
            'contrasena' => Hash::make('password'),
            'rol'        => fake()->randomElement(['vendedor', 'tecnico', 'bodeguero']),
            'activo'     => true,
        ];
    }

    public function inactivo(): static
    {
        return $this->state(fn(array $attributes) => ['activo' => false]);
    }

    public function admin(): static
    {
        return $this->state(fn(array $attributes) => ['rol' => 'admin']);
    }
}
