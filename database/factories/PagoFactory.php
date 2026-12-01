<?php

namespace Database\Factories;

use App\Models\pago;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Proyecto;

/**
 * @extends Factory<pago>
 */
class PagoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'proyecto_id' => Proyecto::inRandomOrder()->value('id'),
            'fecha_pago' => fake()->dateTimeBetween('-5 months', 'now')->format('Y-m-d'),
            'monto' => fake()->randomFloat(2, 50, 400),
            'metodo_pago' => fake()->randomElement(['Efectivo', 'Transferencia', 'Cheque', 'Tarjeta']),
            'referencia' => fake()->bothify('REF-####'),
            'observacion' => fake()->sentence(),
        ];
    }
}
