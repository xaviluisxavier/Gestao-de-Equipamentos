<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Equipment;
use App\Models\Reservation;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEquipamentos = Equipment::count();
        $equipamentosDisponiveis = Equipment::where('estado', 'disponivel')->count();
        $reservasPendentes = Reservation::where('estado', 'pendente')->count();

        $diasSemana = [];
        $dadosGrafico = [];

        for ($i = 5; $i >= 0; $i--) {
            $data = Carbon::now()->subMonths($i);

            $diasSemana[] = ucfirst($data->locale('pt_PT')->monthName);

            $quantidade = Loan::whereYear('created_at', $data->year)
                ->whereMonth('created_at', $data->month)
                ->count();

            $dadosGrafico[] = $quantidade;
        }

        return view('dashboard', compact(
            'totalEquipamentos',
            'equipamentosDisponiveis',
            'reservasPendentes',
            'diasSemana',
            'dadosGrafico'
        ));
    }
}
