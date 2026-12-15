<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class LoanController extends Controller
{
    // Mostra o ecrã com suporte a pesquisa por nome de cliente
    public function index(Request $request)
    {
        $search = $request->input('search');

        // Query base
        $reservasQuery = Reservation::where('estado', 'pendente')->with(['user', 'equipment']);
        $emprestimosQuery = Loan::where('estado', 'ativo')->with(['user', 'equipment']);

        // pesquisa, filtra pelo nome do utilizador/cliente
        if ($search) {
            $reservasQuery->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });

            $emprestimosQuery->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        $reservas = $reservasQuery->get();
        $emprestimos = $emprestimosQuery->get();

        return view('loans.index', compact('reservas', 'emprestimos'));
    }

    // Regista a entrega física do equipamento
    public function store(Request $request)
    {
        $reserva = Reservation::findOrFail($request->reservation_id);

        Loan::create([
            'user_id' => $reserva->user_id,
            'equipment_id' => $reserva->equipment_id,
            'data_levantamento' => Carbon::now(),
            'data_devolucao_prevista' => $reserva->data_fim,
            'estado' => 'ativo',
        ]);

        $reserva->update(['estado' => 'aprovada']);
        $reserva->equipment->update(['estado' => 'emprestado']);

        return redirect()->route('loans.index')->with('success', 'Equipamento entregue ao utilizador!');
    }

    // Regista a devolução do equipamento
    public function update(Loan $loan)
    {
        $loan->update(['estado' => 'devolvido']);
        $loan->equipment->update(['estado' => 'disponivel']);

        return redirect()->route('loans.index')->with('success', 'Equipamento devolvido com sucesso!');
    }
    public function exportPdf(){
        if (!auth()->user()->is_admin) {
            abort(403, 'Acesso Restrito: Apenas para Administradores.');
        }

        $loans = Loan::with(['user', 'equipment'])->get();
        $pdf = Pdf::loadView('pdf.loans_history', compact('loans'));

        return $pdf->download('historico_emprestimos.pdf');
    }
}
