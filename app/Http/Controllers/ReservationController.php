<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ReservaConfirmada;

class ReservationController extends Controller
{
    public function store(Request $request)
    {

        $request->validate([
            'equipment_id' => 'required|exists:equipment,id',
            'data_inicio' => 'required|date|after_or_equal:today',
            'data_fim' => 'required|date|after:data_inicio',
        ]);

        $conflito = Reservation::where('equipment_id', $request->equipment_id)
            ->whereIn('estado', ['pendente', 'aprovada'])
            ->where(function ($query) use ($request) {
                $query->whereBetween('data_inicio', [$request->data_inicio, $request->data_fim])
                    ->orWhereBetween('data_fim', [$request->data_inicio, $request->data_fim])
                    ->orWhere(function ($q) use ($request) {
                        $q->where('data_inicio', '<=', $request->data_inicio)
                            ->where('data_fim', '>=', $request->data_fim);
                    });
            })->exists();

        if ($conflito) {
            return back()->withErrors(['data_inicio' => 'Este equipamento já está reservado para estas datas.']);
        }

        $reservation = Reservation::create([
            'user_id' => auth()->id(),
            'equipment_id' => $request->equipment_id,
            'data_inicio' => $request->data_inicio,
            'data_fim' => $request->data_fim,
            'estado' => 'pendente',
        ]);

        Mail::to(auth()->user()->email)->send(new ReservaConfirmada($reservation));

        return redirect()->route('equipments.index')->with('success', 'Reserva efetuada com sucesso!');
    }
}
