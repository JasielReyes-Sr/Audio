<?php

namespace Database\Factories;

use App\Models\cliente;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<cliente>
 */
class ClienteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $tipo = fake()->randomElement(['Persona', 'Empresa']);

        return [
            'nombre' => fake()->name(),
            'tipo_cliente' => $tipo,
            'identidad' => $tipo === 'Persona' ? fake()->numerify('0801-19##-#####') : null,
            'telefono' => fake()->numerify('9###-####'),
            'correo_electronico' => fake()->safeEmail(),
            'direccion' => fake()->address(),
            'nombre_empresa' => $tipo === 'Empresa' ? fake()->company() : null,
            'estado' => fake()->randomElement(['Activo', 'Inactivo']),
        ];
    }
}
