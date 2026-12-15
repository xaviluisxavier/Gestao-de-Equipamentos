@extends('layouts.main')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Catálogo de Equipamentos</h1>
        @if(auth()->check() && auth()->user()->is_admin)
            <a href="{{ route('equipments.create') }}" class="btn btn-success">Novo Equipamento</a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('equipments.index') }}" method="GET" class="mb-5">
        <div class="input-group shadow-sm">
            <input type="text" name="search" class="form-control form-control-lg"
                   placeholder="Pesquisar por nome ou descrição..."
                   value="{{ request('search') }}">
            <button type="submit" class="btn btn-primary px-4">Pesquisar</button>
            @if(request('search'))
                <a href="{{ route('equipments.index') }}" class="btn btn-outline-secondary px-4">Limpar</a>
            @endif
        </div>
    </form>

    <div class="row">
        @forelse($equipments as $eq)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $eq->nome }}</h5>
                        <p class="card-text flex-grow-1">{{ $eq->descricao }}</p>

                        <div class="mb-3">
                            @if($eq->estado == 'disponivel')
                                <span class="badge bg-success">Disponível</span>
                            @elseif($eq->estado == 'reservado' || $eq->estado == 'emprestado')
                                <span class="badge bg-warning text-dark">{{ ucfirst($eq->estado) }}</span>
                            @else
                                <span class="badge bg-danger">Indisponível</span>
                            @endif
                        </div>

                        @if($eq->estado == 'disponivel' && auth()->check() && !auth()->user()->is_admin)
                            <form action="{{ route('reservations.store') }}" method="POST" class="mt-auto border-top pt-3">
                                @csrf
                                <input type="hidden" name="equipment_id" value="{{ $eq->id }}">

                                <div class="mb-2">
                                    <label class="form-label text-muted small mb-0">Levantar a (Dia):</label>
                                    <input type="date" name="data_inicio" class="form-control form-control-sm" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label text-muted small mb-0">Devolver a (Dia):</label>
                                    <input type="date" name="data_fim" class="form-control form-control-sm" required>
                                </div>
                                <button type="submit" class="btn btn-primary w-100 btn-sm">Reservar</button>
                            </form>
                        @endif

                        @if(auth()->check() && auth()->user()->is_admin)
                            <div class="mt-auto border-top pt-3 d-flex justify-content-between">
                                <a href="{{ route('equipments.edit', $eq->id) }}" class="btn btn-outline-primary btn-sm">Editar</a>
                                <form action="{{ route('equipments.destroy', $eq->id) }}" method="POST" onsubmit="return confirm('Tem a certeza que quer apagar este equipamento?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Apagar</button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center text-muted py-5">
                <h4>Nenhum equipamento encontrado.</h4>
                <p>Tente procurar por outra palavra ou limpe a pesquisa.</p>
            </div>
        @endforelse
    </div>
@endsection
