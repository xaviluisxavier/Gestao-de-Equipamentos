<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LoanApiController extends Controller
{
    // Lista todos os empréstimos (apenas para Admin)
    public function index()
    {
        $emprestimos = Loan::with(['user', 'equipment'])->get();
        return response()->json($emprestimos);
    }

    // Regista a entrega do equipamento
    public function store(Request $request)
    {
        $request->validate([
            'reservation_id' => 'required|exists:reservations,id'
        ]);

        $reserva = Reservation::findOrFail($request->reservation_id);

        $loan = Loan::create([
            'user_id' => $reserva->user_id,
            'equipment_id' => $reserva->equipment_id,
            'data_levantamento' => Carbon::now(),
            'data_devolucao_prevista' => $reserva->data_fim,
            'estado' => 'ativo',
        ]);

        $reserva->update(['estado' => 'aprovada']);
        $reserva->equipment->update(['estado' => 'emprestado']);

        return response()->json([
            'message' => 'Empréstimo registado com sucesso',
            'loan' => $loan
        ], 201);
    }

    // Regista a devolução
    public function update(Loan $loan)
    {
        $loan->update(['estado' => 'devolvido']);
        $loan->equipment->update(['estado' => 'disponivel']);

        return response()->json([
            'message' => 'Equipamento devolvido com sucesso',
            'loan' => $loan
        ]);
    }
}
