<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AgendaSeeder::class,
            CategoriaSeeder::class,
            CitaSeeder::class,
            PacienteSeeder::class,
            ProductoSeeder::class,
            UsuarioSeeder::class,
        ]);
    }
}
