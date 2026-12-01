<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Proyecto;
use App\Models\Servicio;

class ProyectoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Proyecto::factory()->count(10)->create()->each(function ($proyecto) {
            $servicios = $proyecto->paquete
                ? $proyecto->paquete->servicios
                : Servicio::inRandomOrder()->take(2)->get();

            $proyecto->servicios()->sync($servicios->pluck('id'));
        });
    }
}
