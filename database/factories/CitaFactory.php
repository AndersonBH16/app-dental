<?php

namespace Database\Factories;

use App\Models\Paciente;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Cita>
 */
class CitaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // php artisan make:factory CitaFactory --model=Cita

        return [
            'titulo' => $this->faker->sentence(3),
            'descripcion' => $this->faker->paragraph(),
            'fecha' => $this->faker->dateTimeBetween('-1 week', 'now'),
            'hora_inicio' => $this->faker->time('H:i:s', 'now'),
            'hora_fin' => $this->faker->time('H:i:s', 'now'),
            'paciente_id' => Paciente::factory(),
            'estado' => $this->faker->randomElement(['pendiente', 'en proceso', 'terminado', 'cancelado']),
        ];
    }
}
