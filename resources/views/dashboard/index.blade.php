@extends('layouts.app')

@section('title', 'Painel')

@section('content')
<section class="welcome-panel mb-4" aria-labelledby="dashboard-title">
    <div class="welcome-copy">
        <span class="section-eyebrow">Controle de empréstimos</span>
        <h1 id="dashboard-title">Olá, {{ auth()->user()->name }}</h1>
        <p>Acompanhe as chaves emprestadas, registre novas movimentações e consulte o histórico do sistema.</p>
        <a class="btn btn-primary" href="{{ route('loans.create') }}"><i class="bi bi-arrow-left-right me-1" aria-hidden="true"></i>Registrar empréstimo</a>
    </div>
    @if ($funcionario?->foto_path)
        <div class="welcome-visual"><img class="welcome-avatar" src="{{ route('funcionarios.own-photo') }}" alt="Foto de {{ $funcionario->nome }}"></div>
    @else
        <div class="welcome-visual" aria-hidden="true"><i class="bi bi-key-fill"></i></div>
    @endif
</section>

<section aria-labelledby="quick-actions-title">
    <div class="section-heading">
        <div><span class="section-eyebrow">Atalhos</span><h2 id="quick-actions-title">O que você precisa fazer?</h2></div>
    </div>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-3 g-3">
        <div class="col">
            <a class="quick-card" href="{{ route('loans.create') }}">
                <span class="quick-icon"><i class="bi bi-plus-circle" aria-hidden="true"></i></span>
                <h3>Registrar empréstimo</h3>
                <p>Escolha uma chave e informe a pessoa responsável pela retirada.</p>
            </a>
        </div>
        <div class="col">
            <a class="quick-card" href="{{ route('loans.index') }}">
                <span class="quick-icon"><i class="bi bi-clock-history" aria-hidden="true"></i></span>
                <h3>Ver movimentações</h3>
                <p>Consulte o histórico e registre as devoluções de chaves.</p>
            </a>
        </div>
        @if (auth()->user()->admin()->exists())
            <div class="col">
                <a class="quick-card" href="{{ route('admin.funcionarios.index') }}">
                    <span class="quick-icon"><i class="bi bi-people" aria-hidden="true"></i></span>
                    <h3>Pessoas cadastradas</h3>
                    <p>Consulte e organize os cadastros enviados ao sistema.</p>
                </a>
            </div>
        @endif
    </div>
</section>

<section aria-labelledby="summary-title">
    <div class="section-heading">
        <div><span class="section-eyebrow">Visão geral</span><h2 id="summary-title">Resumo do sistema</h2></div>
    </div>
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-4">
            <article class="stat-card">
                <div class="stat-top"><span class="metric-label">Empréstimos em aberto</span><span class="stat-icon"><i class="bi bi-arrow-left-right" aria-hidden="true"></i></span></div>
                <strong class="stat-number text-warning">{{ $activeCount }}</strong>
                <span class="stat-caption">Aguardando devolução</span>
            </article>
        </div>
    </div>
</section>

<section class="card p-3 p-md-4" aria-labelledby="recent-movements-title">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
        <div><span class="section-eyebrow">Acompanhamento</span><h2 class="h5 fw-bold mt-1 mb-0" id="recent-movements-title">Movimentações recentes</h2></div>
        <a class="btn btn-outline-primary btn-sm" href="{{ route('loans.index') }}">Ver histórico<i class="bi bi-arrow-right ms-2" aria-hidden="true"></i></a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped mb-0" data-bs-theme="dark">
            <thead><tr><th>Chave</th><th>Responsável</th><th>Data e hora</th><th>Situação</th></tr></thead>
            <tbody>
                @forelse ($recentLoans as $loan)
                    <tr>
                        <td class="fw-semibold">{{ $loan->chave->name }}</td>
                        <td>{{ $loan->person }}</td>
                        <td>{{ $loan->loaned_at->format('d/m/Y H:i') }}</td>
                        <td><span class="badge {{ $loan->returned_at ? 'text-bg-secondary' : 'text-bg-warning' }}">{{ $loan->returned_at ? 'Devolvida' : 'Em aberto' }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-secondary py-5"><i class="bi bi-inbox d-block fs-3 mb-2" aria-hidden="true"></i>Nenhuma movimentação registrada.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
