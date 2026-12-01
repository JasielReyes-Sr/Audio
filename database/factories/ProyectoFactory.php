<?php

namespace Database\Factories;

use App\Models\proyecto;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Cliente;
use App\Models\Paquete;

/**
 * @extends Factory<proyecto>
 */
class ProyectoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $inicio = fake()->dateTimeBetween('-5 months', 'now');

        return [
            'cliente_id' => Cliente::inRandomOrder()->value('id'),
            'paquete_id' => fake()->boolean(60) ? Paquete::inRandomOrder()->value('id') : null,
            'nombre_proyecto' => fake()->sentence(3),
            'tipo_proyecto' => fake()->randomElement([
                'Video corporativo',
                'Fotografía comercial',
                'Redes sociales',
                'Evento',
                'Marketing digital',
            ]),
            'fecha_inicio' => $inicio->format('Y-m-d'),
            'fecha_entrega' => fake()->dateTimeBetween($inicio, '+2 months')->format('Y-m-d'),
            'lugar_produccion' => fake()->city(),
            'descripcion' => fake()->sentence(),
            'presupuesto_total' => fake()->randomFloat(2, 5000, 15000),
            'estado' => fake()->randomElement([
                'Pendiente',
                'En producción',
                'En revisión',
                'Entregado',
                'Cancelado',
            ]),
            'created_at' => $inicio,
        ];
    }
}
