@extends('layouts.main')

@section('content')
    <div class="card shadow-sm mt-4">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">Editar Equipamento: {{ $equipment->nome }}</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('equipments.update', $equipment->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Nome do Equipamento</label>
                    <input type="text" name="nome" class="form-control" value="{{ $equipment->nome }}" required>
                </div>

                <div class="mb-3">
                    <label>Descrição</label>
                    <textarea name="descricao" class="form-control" rows="3" required>{{ $equipment->descricao }}</textarea>
                </div>

                <div class="mb-3">
                    <label>Estado</label>
                    <select name="estado" class="form-select">
                        <option value="disponivel" {{ $equipment->estado == 'disponivel' ? 'selected' : '' }}>Disponível</option>
                        <option value="indisponivel" {{ $equipment->estado == 'indisponivel' ? 'selected' : '' }}>Indisponível</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Atualizar Equipamento</button>
                <a href="{{ route('equipments.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
@endsection
