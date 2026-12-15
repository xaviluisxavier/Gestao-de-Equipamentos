<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Equipamentos</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="{{ asset('js/scripts.js') }}"></script>

</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top py-3">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ route('home') }}">
            <i class="bi bi-box-seam me-2 text-warning fs-4"></i> Equipamentos
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuPrincipal">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3">
                <li class="nav-item">
                    <a class="nav-link fs-6" href="{{ route('equipments.index') }}">
                        <i class="bi bi-grid me-1"></i> Catálogo
                    </a>
                </li>
                @auth
                    @if(auth()->user()->is_admin)
                        <li class="nav-item ms-lg-2">
                            <a class="nav-link fs-6 text-warning fw-medium" href="{{ route('dashboard') }}">
                                <i class="bi bi-speedometer2 me-1"></i> Dashboard
                            </a>
                        </li>
                    @endif
                @endauth
            </ul>

            <div class="d-flex align-items-center text-white">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm me-2 px-3 rounded-pill">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm px-3 rounded-pill shadow-sm">
                        <i class="bi bi-person-plus me-1"></i> Registar
                    </a>
                @endguest
                @auth
                    <span class="me-3 align-self-center text-light">
                        <i class="bi bi-person-circle me-1"></i> Olá, <strong>{{ auth()->user()->name }}</strong>!
                    </span>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm px-3 rounded-pill shadow-sm">
                            <i class="bi bi-box-arrow-right me-1"></i> Sair
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main class="container my-5">
    @yield('content')
</main>

<footer class="mt-auto bg-white border-top shadow-sm py-4">
    <div class="container text-center">
        <div class="row align-items-center">
            <div class="col-md-4 text-md-start mb-3 mb-md-0">
                <h5 class="fw-bold text-dark mb-0">Partilha de Equipamentos</h5>
                <small class="text-muted">Universidade dos Açores &copy; {{ date('Y') }}</small>
            </div>

            <div class="col-md-4 mb-3 mb-md-0">
                <a href="#" class="text-decoration-none text-muted mx-2 link-hover">Termos</a>
                <a href="#" class="text-decoration-none text-muted mx-2 link-hover">Privacidade</a>
                <a href="#" class="text-decoration-none text-muted mx-2 link-hover">Suporte</a>
            </div>

            <div class="col-md-4 text-md-end text-muted small">
                Desenvolvido por Grupo 11<br>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
