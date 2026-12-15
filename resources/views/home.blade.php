@extends('layouts.main')

@section('content')
    <div class="position-relative overflow-hidden w-100 rounded-4 mb-5 border shadow-sm" style="background-color: white; margin-top: -10px;">

        <div class="container py-5 px-4 position-relative" style="z-index: 2;">
            <div class="row align-items-center min-vh-50 py-4 py-lg-5">

                <div class="col-12 col-lg-6 text-center text-lg-start mb-5 mb-lg-0">
                    <h1 class="display-4 fw-bolder text-dark mb-4" style="letter-spacing: -1.5px;">
                        Gestão de<br>
                        <span class="text-primary">Equipamentos</span>
                    </h1>

                    <p class="lead text-secondary mb-5 pe-lg-4" style="font-size: 1.15rem; line-height: 1.6;">
                        A solução centralizada para reservar material audiovisual e informático. Evite conflitos de calendário, agilize o processo de requisição e acompanhe tudo em tempo real.
                    </p>

                    <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center justify-content-lg-start">
                        @auth
                            <a href="{{ route('equipments.index') }}" class="btn btn-primary btn-lg rounded-pill shadow-sm px-4 d-flex align-items-center justify-content-center gap-2">
                                <i class="bi bi-grid-fill"></i> Aceder ao Catálogo
                            </a>
                            @if(auth()->user()->is_admin)
                                <a href="{{ route('dashboard') }}" class="btn btn-dark btn-lg rounded-pill px-4 shadow-sm d-flex align-items-center justify-content-center gap-2">
                                    <i class="bi bi-speedometer2"></i> Dashboard
                                </a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary btn-lg rounded-pill shadow-sm px-5 d-flex align-items-center justify-content-center gap-2">
                                Iniciar Sessão <i class="bi bi-arrow-right"></i>
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-outline-dark btn-lg rounded-pill px-5 d-flex align-items-center justify-content-center border-2">
                                Criar Conta
                            </a>
                        @endauth
                    </div>
                </div>

                <div class="col-12 col-lg-6 px-3 px-lg-0 mt-4 mt-lg-0">
                    <div class="position-relative">

                        <div class="card border-0 shadow-sm rounded-4 position-absolute opacity-50 bg-light d-none d-lg-block" style="width: 80%; right: -5%; top: 20px; transform: rotate(5deg);">
                            <div class="card-body p-4">
                                <div class="d-flex gap-3 align-items-center mb-3">
                                    <div class="bg-secondary rounded bg-opacity-20" style="width: 50px; height: 50px;"></div>
                                    <div class="w-100">
                                        <div class="bg-secondary rounded bg-opacity-20 mb-2" style="height: 15px; width: 60%;"></div>
                                        <div class="bg-secondary rounded bg-opacity-20" style="height: 10px; width: 40%;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card border-0 shadow-lg rounded-4 position-relative z-3 hero-float bg-white mx-auto" style="max-width: 500px;">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="bg-primary bg-opacity-10 text-primary rounded px-3 py-3 fs-3">
                                            <i class="bi bi-laptop"></i>
                                        </div>
                                        <div>
                                            <h5 class="fw-bold mb-0 text-dark">{{ $destaque->nome ?? 'Equipamento' }}</h5>
                                            <small class="text-muted">Categoria: {{ $destaque->categoria ?? 'Geral' }}</small>
                                        </div>
                                    </div>
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2 border border-success-subtle">Popular</span>
                                </div>

                                <div class="row text-center g-2 g-md-3">
                                    <div class="col-6 col-md-4">
                                        <div class="bg-light rounded-4 p-2 p-md-3 border h-100 d-flex flex-column justify-content-center">
                                            <h5 class="fw-bold mb-0 text-dark">48h</h5>
                                            <small class="text-muted" style="font-size: 11px;">Tempo Máximo</small>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-4">
                                        <div class="bg-light rounded-4 p-2 p-md-3 border h-100 d-flex flex-column justify-content-center">
                                            <h5 class="fw-bold mb-0 text-dark">
                                                <i class="bi bi-graph-up-arrow text-primary"></i> {{ $destaque->loans_count ?? 0 }}
                                            </h5>
                                            <small class="text-muted" style="font-size: 11px;">Requisições</small>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4 mt-3 mt-md-0">
                                        <a href="{{ route('equipments.index', ['search' => $destaque->nome ?? '']) }}" class="btn btn-primary w-100 h-100 d-flex align-items-center justify-content-center rounded-4 shadow-sm py-2" style="min-height: 60px;">
                                            <i class="bi bi-calendar2-check fs-4"></i>
                                            <span class="d-inline-block d-md-none ms-2 fw-bold">Requisitar</span>
                                        </a>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="container pb-5">
        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 text-center feature-card bg-white">
                    <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-circle mb-4 mx-auto" style="width: 70px; height: 70px;">
                        <i class="bi bi-search fs-2"></i>
                    </div>
                    <h5 class="fw-bold text-dark">Pesquisa Inteligente</h5>
                    <p class="text-muted small mb-0">Encontre o material exato através de filtros.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 text-center feature-card bg-white">
                    <div class="d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success rounded-circle mb-4 mx-auto" style="width: 70px; height: 70px;">
                        <i class="bi bi-shield-check fs-2"></i>
                    </div>
                    <h5 class="fw-bold text-dark">Reservas sem Conflitos</h5>
                    <p class="text-muted small mb-0">O sistema inteligente de calendário impede sobreposições, garantindo que não há duplas marcações.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 text-center feature-card bg-white">
                    <div class="d-inline-flex align-items-center justify-content-center bg-warning bg-opacity-10 text-warning rounded-circle mb-4 mx-auto" style="width: 70px; height: 70px;">
                        <i class="bi bi-envelope-paper fs-2"></i>
                    </div>
                    <h5 class="fw-bold text-dark">Alertas Automáticos</h5>
                    <p class="text-muted small mb-0">Receba notificações no e-mail sobre o estado da requisição.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
