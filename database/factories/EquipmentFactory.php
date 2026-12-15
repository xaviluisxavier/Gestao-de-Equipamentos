<?php

namespace Database\Factories;

use App\Models\Equipment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Equipment>
 */
class EquipmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // lista de equipamentos
        $nomes = [
            'Projetor Epson HD', 'Portátil Lenovo ThinkPad',
            'Câmera Canon DSLR', 'Tripé de Alumínio',
            'Microfone', 'Cabo HDMI 5m', 'Apresentador Logitech'
        ];

        return [
            // Gera um nome da lista + uma referencia aleatória
            'nome' => fake()->randomElement($nomes) . ' - ' . fake()->bothify('??###'),

            // Gera um parágrafo de texto
            'descricao' => fake()->realText(100),

            // Escolhe o estado aleatoriamente
            'estado' => fake()->randomElement(['disponivel', 'reservado', 'emprestado', 'indisponivel']),
        ];
    }
}
