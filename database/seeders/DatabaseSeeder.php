<?php

namespace Database\Seeders;

use App\Models\Loan;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Equipment;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Cria o Administrador principal
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@fct.pt',
            'password' => bcrypt('password'),
            'is_admin' => true,
        ]);

        // Cria utilizadores e equipamentos e guarda-os em variáveis
        $users = User::factory(10)->create();
        $equipments = Equipment::factory(50)->create();

        // Cria 30 reservas e 30 empréstimos usando os registos de cima
        Reservation::factory(30)->recycle($users)->recycle($equipments)->create();
        Loan::factory(30)->recycle($users)->recycle($equipments)->create();
    }
}
