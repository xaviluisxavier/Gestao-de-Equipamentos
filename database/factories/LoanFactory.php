<?php

namespace Database\Factories;

use App\Models\Equipment;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Loan>
 */
class LoanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $dataLevantamento = fake()->dateTimeBetween('-6 months', 'now');
        $dataPrevista = (clone $dataLevantamento)->modify('+' . rand(3, 14) . ' days');

        return [
            'user_id' => User::factory(),
            'equipment_id' => Equipment::factory(),
            'data_levantamento' => $dataLevantamento,
            'data_devolucao_prevista' => $dataPrevista,
            'estado' => fake()->randomElement(['ativo', 'devolvido', 'atrasado']),
            'created_at' => $dataLevantamento,
            'updated_at' => $dataLevantamento,
        ];
    }
}
