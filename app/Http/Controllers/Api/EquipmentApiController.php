<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use Illuminate\Http\Request;

class EquipmentApiController extends Controller
{
    // READ: Devolve todos os equipamentos
    public function index()
    {
        return response()->json(Equipment::all(), 200);
    }

    // CREATE: Cria um novo equipamento via API
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'required|string',
            'estado' => 'required|in:disponivel,indisponivel,reservado,emprestado',
        ]);

        $equipment = Equipment::create($validated);

        return response()->json($equipment, 201);
    }

    // READ: Devolve um único equipamento pelo ID
    public function show($id)
    {
        $equipment = Equipment::find($id);

        if (!$equipment) {
            return response()->json(['message' => 'Equipamento não encontrado'], 404);
        }

        return response()->json($equipment, 200);
    }

    // UPDATE: Atualiza os dados de um equipamento
    public function update(Request $request, $id)
    {
        $equipment = Equipment::find($id);

        if (!$equipment) {
            return response()->json(['message' => 'Equipamento não encontrado'], 404);
        }

        $validated = $request->validate([
            'nome' => 'sometimes|string|max:255',
            'descricao' => 'sometimes|string',
            'estado' => 'sometimes|in:disponivel,indisponivel,reservado,emprestado',
        ]);

        $equipment->update($validated);

        return response()->json($equipment, 200);
    }

    // DELETE: Apaga um equipamento
    public function destroy($id)
    {
        $equipment = Equipment::find($id);

        if (!$equipment) {
            return response()->json(['message' => 'Equipamento não encontrado'], 404);
        }

        $equipment->delete();

        return response()->json(['message' => 'Equipamento apagado com sucesso'], 200);
    }
}
