<?php

namespace Database\Factories;

use App\Models\Equipment;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Reservation>
 */
class ReservationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'equipment_id' => Equipment::factory(),
            'data_inicio' => fake()->dateTimeBetween('-1 week', 'now'),
            'data_fim' => fake()->dateTimeBetween('now', '+1 week'),
            'estado' => fake()->randomElement(['pendente', 'aprovada', 'cancelada']),
        ];
    }
}
