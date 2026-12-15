@extends('layouts.main')

@section('content')
    <div class="card shadow-sm mt-4">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">Adicionar Novo Equipamento</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('equipments.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label>Nome do Equipamento</label>
                    <input type="text" name="nome" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Descrição</label>
                    <textarea name="descricao" class="form-control" rows="3" required></textarea>
                </div>

                <div class="mb-3">
                    <label>Estado Inicial</label>
                    <select name="estado" class="form-select">
                        <option value="disponivel">Disponível</option>
                        <option value="indisponivel">Indisponível (Manutenção)</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-success">Guardar Equipamento</button>
                <a href="{{ route('equipments.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
@endsection
