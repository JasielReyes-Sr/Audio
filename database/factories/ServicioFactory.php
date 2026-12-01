<?php

namespace Database\Factories;

use App\Models\servicio;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<servicio>
 */
class ServicioFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nombres = [
            'Producción de videos corporativos',
            'Fotografía comercial',
            'Grabación de videos publicitarios',
            'Edición de videos',
            'Diseño gráfico',
            'Administración de redes sociales',
            'Creación de reels y videos cortos',
            'Cobertura audiovisual de eventos',
            'Producción de campañas digitales',
        ];

        return [
            'nombre' => $nombres[array_rand($nombres)],
            'categoria' => fake()->randomElement(['Video', 'Fotografía', 'Diseño', 'Marketing', 'Eventos']),
            'descripcion' => fake()->sentence(),
            'precio_base' => fake()->randomFloat(2, 300, 2000),
            'duracion_estimada' => fake()->numberBetween(1, 30),
            'estado' => fake()->randomElement(['Activo', 'Inactivo']),
        ];
    }
}
