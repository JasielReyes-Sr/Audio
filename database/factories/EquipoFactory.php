<?php

namespace Database\Factories;

use App\Models\equipo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<equipo>
 */
class EquipoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => fake()->words(2, true),
            'categoria' => fake()->randomElement([
                'Cámaras fotográficas',
                'Cámaras de video',
                'Lentes',
                'Trípodes',
                'Micrófonos',
                'Iluminación profesional',
                'Drones',
                'Estabilizadores',
                'Computadoras de edición',
                'Accesorios de producción',
            ]),
            'descripcion' => fake()->sentence(),
            'cantidad_total' => 10,
            'cantidad_disponible' => fake()->numberBetween(0, 10),
            'precio_alquiler' => fake()->randomFloat(2, 10, 120),
            'estado' => fake()->randomElement(['Activo', 'Inactivo']),
        ];
    }
}
