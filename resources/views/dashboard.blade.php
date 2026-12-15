@extends('layouts.main')

@section('content')
    <div class="container-fluid py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="fw-bold text-dark mb-0"><i class="bi bi-speedometer2 text-primary me-2"></i> Dashboard de Administração</h1>
                <p class="text-muted small mb-0">Gestão centralizada do sistema de equipamentos</p>
            </div>
            <a href="{{ route('loans.pdf') }}" class="btn btn-outline-danger rounded-pill shadow-sm">
                <i class="bi bi-file-earmark-pdf me-1"></i> Exportar PDF
            </a>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4" style="background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%); color: white;">
                    <div class="card-body p-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 text-uppercase fw-bold mb-1">Total de Equipamentos</h6>
                            <h2 class="display-5 fw-bold mb-0">{{ $totalEquipamentos ?? 0 }}</h2>
                        </div>
                        <i class="bi bi-box-seam fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
                    <div class="card-body p-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 text-uppercase fw-bold mb-1">Equipamentos Disponíveis</h6>
                            <h2 class="display-5 fw-bold mb-0">{{ $equipamentosDisponiveis ?? 0 }}</h2>
                        </div>
                        <i class="bi bi-check-circle fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white;">
                    <div class="card-body p-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 text-uppercase fw-bold mb-1">Reservas Pendentes</h6>
                            <h2 class="display-5 fw-bold mb-0">{{ $reservasPendentes ?? 0 }}</h2>
                        </div>
                        <i class="bi bi-clock-history fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <h4 class="fw-bold mb-3"><i class="bi bi-lightning-charge-fill text-warning me-2"></i> Ações Rápidas</h4>
        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="card shadow-sm h-100 border-0 rounded-4">
                    <div class="card-body p-4 text-center d-flex flex-column">
                        <div class="mb-3">
                            <i class="bi bi-grid-3x3-gap fs-1 text-primary"></i>
                        </div>
                        <h5 class="card-title fw-bold">Catálogo de Equipamentos</h5>
                        <p class="card-text text-muted flex-grow-1">Adicione, edite ou remova material existente na base de dados.</p>
                        <a href="{{ route('equipments.index') }}" class="btn btn-outline-primary rounded-pill w-100 mt-3 py-2 fw-medium">
                            Gerir Equipamentos
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow-sm h-100 border-0 rounded-4">
                    <div class="card-body p-4 text-center d-flex flex-column">
                        <div class="mb-3">
                            <i class="bi bi-arrow-left-right fs-1 text-warning"></i>
                        </div>
                        <h5 class="card-title fw-bold">Balcão de Empréstimos</h5>
                        <p class="card-text text-muted flex-grow-1">Aprove as reservas pendentes, registe entregas e valide devoluções de material.</p>
                        <a href="{{ route('loans.index') }}" class="btn btn-warning rounded-pill w-100 mt-3 py-2 text-dark fw-bold">
                            Aceder ao Balcão
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                    <h5 class="fw-bold mb-3">Movimento de Requisições (Últimos Meses)</h5>
                    <canvas id="Grafico"
                            data-labels="{{ json_encode($diasSemana) }}"
                            data-values="{{ json_encode($dadosGrafico) }}">
                    </canvas>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endsection
