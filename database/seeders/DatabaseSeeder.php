<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@productora.com',
            'password' => Hash::make('admin12345'),
            'role' => 'admin',
        ]);

        $this->call([
            ClienteSeeder::class,
            ServicioSeeder::class,
            EquipoSeeder::class,
            PaqueteSeeder::class,
            ProyectoSeeder::class,
            PagoSeeder::class,
        ]);
    }
}
