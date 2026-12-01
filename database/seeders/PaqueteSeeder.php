<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Paquete;
use App\Models\Servicio;

class PaqueteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Paquete::factory()->count(5)->create()->each(function ($paquete) {
            $paquete->servicios()->sync(Servicio::inRandomOrder()->take(3)->pluck('id'));
        });
    }
}
