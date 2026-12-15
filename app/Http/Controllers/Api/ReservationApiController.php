<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationApiController extends Controller
{
    // READ: Lista todas as reservas (incluindo dados do utilizador e do equipamento)
    public function index()
    {
        $reservations = Reservation::with(['user', 'equipment'])->get();
        return response()->json($reservations, 200);
    }

    // CREATE: Cria uma nova reserva via API
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'equipment_id' => 'required|exists:equipment,id',
            'data_inicio' => 'required|date|after_or_equal:today',
            'data_fim' => 'required|date|after:data_inicio',
            'estado' => 'nullable|in:pendente,aprovada,rejeitada,cancelada',
        ]);

        if (!isset($validated['estado'])) {
            $validated['estado'] = 'pendente';
        }

        $reservation = Reservation::create($validated);

        return response()->json($reservation->load(['user', 'equipment']), 201);
    }

    // READ: Mostra uma reserva específica por ID
    public function show($id)
    {
        $reservation = Reservation::with(['user', 'equipment'])->find($id);

        if (!$reservation) {
            return response()->json(['message' => 'Reserva não encontrada'], 404);
        }

        return response()->json($reservation, 200);
    }

    // UPDATE: Atualiza uma reserva (por exemplo, alterar datas ou estado)
    public function update(Request $request, $id)
    {
        $reservation = Reservation::find($id);

        if (!$reservation) {
            return response()->json(['message' => 'Reserva não encontrada'], 404);
        }

        $validated = $request->validate([
            'data_inicio' => 'sometimes|date',
            'data_fim' => 'sometimes|date|after:data_inicio',
            'estado' => 'sometimes|in:pendente,aprovada,rejeitada,cancelada',
        ]);

        $reservation->update($validated);

        return response()->json($reservation->load(['user', 'equipment']), 200);
    }

    // DELETE: Apaga/cancela uma reserva
    public function destroy($id)
    {
        $reservation = Reservation::find($id);

        if (!$reservation) {
            return response()->json(['message' => 'Reserva não encontrada'], 404);
        }

        $reservation->delete();

        return response()->json(['message' => 'Reserva apagada com sucesso'], 200);
    }
}
