<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    public function home()
    {
        $destaque = Equipment::withCount('loans')
            ->orderBy('loans_count', 'desc')
            ->first();

        return view('home', compact('destaque'));
    }

    public function index(Request $request)
    {
        $query = Equipment::query();

        // Se o utilizador preencheu a barra de pesquisa
        if ($request->filled('search')) {
            $query->where('nome', 'like', '%' . $request->search . '%')
                ->orWhere('descricao', 'like', '%' . $request->search . '%');
        }

        $equipments = $query->get();

        return view('equipments.index', compact('equipments'));
    }

    public function show()
    {
        return redirect()->route('equipments.index');
    }

    public function create()
    {
        return view('equipments.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'required|string',
            'estado' => 'required|in:disponivel,reservado,emprestado,indisponivel',
        ]);

        Equipment::create($request->all());
        return redirect()->route('equipments.index')->with('success', 'Equipamento adicionado com sucesso!');
    }

    public function edit(Equipment $equipment)
    {
        return view('equipments.edit', compact('equipment'));
    }

    public function update(Request $request, Equipment $equipment)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'required|string',
            'estado' => 'required|in:disponivel,reservado,emprestado,indisponivel',
        ]);

        $equipment->update($request->all());
        return redirect()->route('equipments.index')->with('success', 'Equipamento atualizado com sucesso!');
    }

    public function destroy(Equipment $equipment)
    {
        $equipment->delete();
        return redirect()->route('equipments.index')->with('success', 'Equipamento removido do sistema.');
    }
}
