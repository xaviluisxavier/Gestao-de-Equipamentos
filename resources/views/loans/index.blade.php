@extends('layouts.main')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Balcão de Empréstimos</h1>
        <div class="d-flex gap-2">
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Voltar à Dashboard</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('loans.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-9">
                    <input type="text" name="search" class="form-control" placeholder="Pesquisar por nome do cliente..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">Pesquisar</button>
                    @if(request('search'))
                        <a href="{{ route('loans.index') }}" class="btn btn-outline-secondary">Limpar</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <h4 class="mb-3 text-warning">A Levantar (Reservas)</h4>
            @forelse($reservas as $reserva)
                <div class="card shadow-sm mb-3 border-warning">
                    <div class="card-body">
                        <h5 class="card-title">{{ $reserva->equipment->nome }}</h5>
                        <p class="mb-1"><strong>Utilizador:</strong> {{ $reserva->user->name }}</p>
                        <p class="mb-1"><strong>Levanta a:</strong> {{ date('d/m/Y', strtotime($reserva->data_inicio)) }}</p>
                        <p class="mb-3"><strong>Devolve a:</strong> {{ date('d/m/Y', strtotime($reserva->data_fim)) }}</p>

                        <form action="{{ route('loans.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="reservation_id" value="{{ $reserva->id }}">
                            <button type="submit" class="btn btn-warning w-100">Registar Entrega</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-muted">Nenhuma reserva encontrada.</p>
            @endforelse
        </div>

        <div class="col-md-6">
            <h4 class="mb-3 text-primary">A Devolver (Empréstimos)</h4>
            @forelse($emprestimos as $emprestimo)
                <div class="card shadow-sm mb-3 border-primary">
                    <div class="card-body">
                        <h5 class="card-title">{{ $emprestimo->equipment->nome }}</h5>
                        <p class="mb-1"><strong>Utilizador:</strong> {{ $emprestimo->user->name }}</p>
                        <p class="mb-3"><strong>Levantado a:</strong> {{ date('d/m/Y \à\s H:i', strtotime($emprestimo->data_levantamento)) }}</p>

                        <form action="{{ route('loans.update', $emprestimo->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-primary w-100">Registar Devolução</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-muted">Nenhum empréstimo encontrado.</p>
            @endforelse
        </div>
    </div>
@endsection
