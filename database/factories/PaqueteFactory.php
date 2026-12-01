<?php

namespace Database\Factories;

use App\Models\paquete;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<paquete>
 */
class PaqueteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => fake()->randomElement([
                'Paquete de fotografía comercial',
                'Paquete de video corporativo',
                'Paquete de contenido para redes sociales',
                'Paquete de marketing digital',
                'Paquete de producción audiovisual premium',
            ]),
            'descripcion' => fake()->sentence(),
            'precio' => fake()->randomFloat(2, 1000, 5000),
            'duracion' => fake()->numberBetween(5, 45),
            'estado' => fake()->randomElement(['Activo', 'Inactivo']),
        ];
    }
}
