<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Controle de Chaves') · Controle de Chaves</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --ink: #252a34; --brand: #243b64; --muted: #697586; --line: #dee2e6; }
        body { min-height: 100vh; color: var(--ink); background: #f3f4f6 url('{{ asset('images/fundo-geometrico.jpg') }}') center / cover fixed no-repeat; font-family: system-ui, -apple-system, "Segoe UI", sans-serif; }
        .navbar { min-height: 68px; }
        .navbar-brand { color: var(--brand); font-weight: 750; letter-spacing: -.025em; }
        .brand-mark { display: inline-grid; place-items: center; width: 38px; height: 38px; margin-right: .5rem; border-radius: 9px; color: #fff; background: var(--brand); }
        .app-container { max-width: 1500px; }
        .page-title { font-size: clamp(1.5rem, 3vw, 1.9rem); font-weight: 750; letter-spacing: -.035em; }
        .page-subtitle { color: var(--muted); }
        .card { border: 1px solid rgba(222, 226, 230, .9); border-radius: 12px; background: rgba(248, 249, 250, .96); box-shadow: 0 .35rem 1.2rem rgba(27, 39, 56, .09); }
        .btn-primary { --bs-btn-bg: var(--brand); --bs-btn-border-color: var(--brand); --bs-btn-hover-bg: #182d50; --bs-btn-hover-border-color: #182d50; }
        .btn { border-radius: 6px; }
        .form-control, .form-select { min-height: 42px; }
        .auth-card { padding: 1.5rem; }
        .auth-card .form-control { margin-bottom: .8rem !important; }
        .table { --bs-table-bg: transparent; }
        .table[data-bs-theme="dark"] { --bs-table-bg: #252a34; --bs-table-striped-bg: #2d333f; --bs-table-color: #f8f9fa; --bs-table-striped-color: #f8f9fa; --bs-table-border-color: #414957; }
        .table thead th { vertical-align: middle; font-size: .82rem; }
        .table tbody td { vertical-align: middle; }
        .pagination { margin-bottom: 0; }
        .topbar-avatar { display: inline-grid; place-items: center; width: 34px; height: 34px; overflow: hidden; border-radius: 50%; color: var(--brand); background: #e8edf5; }
        .topbar-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .welcome-panel { min-height: 210px; display: flex; align-items: center; justify-content: space-between; gap: 1.5rem; padding: clamp(1.5rem, 4vw, 2.5rem); border: 1px solid rgba(222, 226, 230, .9); border-radius: 12px; background: rgba(248, 249, 250, .96); box-shadow: 0 .35rem 1.2rem rgba(27, 39, 56, .09); }
        .welcome-visual { display: grid; flex: 0 0 132px; place-items: center; width: 132px; height: 132px; border-radius: 50%; color: var(--brand); background: #e8edf5; font-size: 3.5rem; }
        .welcome-avatar { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; }
        .quick-card { display: flex; height: 100%; min-height: 160px; flex-direction: column; padding: 1.25rem; border: 1px solid var(--line); border-radius: 10px; color: inherit; background: rgba(248, 249, 250, .96); text-decoration: none; box-shadow: 0 .25rem .9rem rgba(27, 39, 56, .07); }
        .quick-card:hover { color: inherit; background: #fff; box-shadow: 0 .5rem 1.2rem rgba(27, 39, 56, .13); }
        .quick-icon { display: grid; width: 40px; height: 40px; margin-bottom: .9rem; place-items: center; border-radius: 8px; color: var(--brand); background: #e8edf5; font-size: 1.15rem; }
        .quick-card h3 { font-size: 1rem; font-weight: 700; }
        .quick-card p, .stat-caption { margin-bottom: 0; color: var(--muted); font-size: .88rem; }
        .stat-card { height: 100%; padding: 1.25rem; border: 1px solid var(--line); border-radius: 10px; background: rgba(248, 249, 250, .96); }
        .stat-number { display: block; margin: .55rem 0; font-size: 2rem; font-weight: 750; }
        @media (max-width: 575.98px) { .welcome-visual { flex-basis: 72px; width: 72px; height: 72px; font-size: 2rem; } }
        .login-page { background: #fff; }
        .auth-login-panel { width: min(100%, 480px); margin: 3rem auto 0; }
        .auth-register-panel { border-radius: .75rem; }
    </style>
</head>
<body class="{{ request()->routeIs('login', 'admin.login') ? 'login-page' : '' }}">
@auth
@php($navbarFuncionario = \App\Models\Funcionario::query()->where('email', auth()->user()->email)->first())
<nav class="navbar navbar-expand-lg bg-body-tertiary shadow-sm">
    <div class="container-fluid app-container px-3 px-lg-4">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('dashboard') }}"><span class="brand-mark"><i class="bi bi-key-fill" aria-hidden="true"></i></span><span>Controle de Chaves</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#main-navigation" aria-controls="main-navigation" aria-expanded="false" aria-label="Abrir menu"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="main-navigation">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-semibold' : '' }}" href="{{ route('dashboard') }}">Painel</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('keys.*') ? 'active fw-semibold' : '' }}" href="{{ route('keys.index') }}">Chaves</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('loans.*') ? 'active fw-semibold' : '' }}" href="{{ route('loans.index') }}">Movimentações</a></li>
                @if (auth()->user()->admin()->exists())
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.funcionarios.*') ? 'active fw-semibold' : '' }}" href="{{ route('admin.funcionarios.index') }}">Pessoas cadastradas</a></li>
                @endif
            </ul>
            <div class="d-flex align-items-center gap-2 gap-sm-3 border-top pt-3 mt-2 border-lg-0 pt-lg-0 mt-lg-0">
                <span class="topbar-avatar">
                    @if ($navbarFuncionario?->foto_path)
                        <img src="{{ route('funcionarios.own-photo') }}" alt="Foto de {{ auth()->user()->name }}">
                    @else
                        <i class="bi bi-person-fill" aria-hidden="true"></i>
                    @endif
                </span>
                <span class="small text-secondary">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline-secondary btn-sm" type="submit"><i class="bi bi-box-arrow-right me-1" aria-hidden="true"></i>Sair</button>
                </form>
            </div>
        </div>
    </div>
</nav>
<main class="container-fluid app-container px-3 px-lg-4 py-4 py-lg-5">
    @if (session('status')) <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">{{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button></div> @endif
    @if (session('error')) <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button></div> @endif
    @yield('content')
</main>
@else
@unless (request()->routeIs('login', 'admin.login'))
<nav class="navbar navbar-expand-lg bg-body-tertiary shadow-sm">
    <div class="container app-container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('login') }}"><span class="brand-mark"><i class="bi bi-key-fill" aria-hidden="true"></i></span><span>Controle de Chaves</span></a>
    </div>
</nav>
@endunless
<main class="container app-container py-4 py-lg-5">
    @if (session('status')) <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">{{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button></div> @endif
    @if (session('error')) <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button></div> @endif
    @yield('content')
</main>
@endauth
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYjWnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
@vite(['resources/js/app.js'])
<script>document.querySelectorAll('[data-confirm]').forEach((form) => form.addEventListener('submit', (event) => { if (!window.confirm(form.dataset.confirm)) event.preventDefault(); }));</script>
@stack('scripts')
</body>
</html>
