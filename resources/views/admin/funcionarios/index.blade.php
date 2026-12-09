@extends('layouts.app')

@section('title', 'Pessoas cadastradas')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <h1 class="page-title mb-1">Pessoas cadastradas</h1>
        <p class="page-subtitle mb-0">Funcionários registrados no sistema.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <span class="badge text-bg-light border px-3 py-2">{{ $funcionarios->total() }} {{ $funcionarios->total() === 1 ? 'pessoa' : 'pessoas' }}</span>
        <a class="btn btn-primary" href="{{ route('keys.create') }}"><i class="bi bi-key me-1" aria-hidden="true"></i>Cadastrar chave</a>
    </div>
</div>

<div class="card p-3 p-md-4">
    <form class="row g-2 align-items-center mb-4" method="GET" action="{{ route('admin.funcionarios.index') }}">
        <div class="col-12 col-md">
            <label class="visually-hidden" for="search">Pesquisar por nome</label>
            <input class="form-control" id="search" name="search" type="search" value="{{ $termo }}" placeholder="Pesquisar por nome" autocomplete="off">
        </div>
        <div class="col-12 col-md-auto d-flex gap-2">
            <button class="btn btn-primary" type="submit"><i class="bi bi-search me-1" aria-hidden="true"></i>Pesquisar</button>
            @if ($termo !== '') <a class="btn btn-outline-secondary" href="{{ route('admin.funcionarios.index') }}">Limpar</a> @endif
        </div>
    </form>

    @if ($funcionarios->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-people display-5 text-secondary" aria-hidden="true"></i>
            <h2 class="h5 mt-3">{{ $termo !== '' ? 'Nenhuma pessoa encontrada' : 'Ainda não há pessoas cadastradas' }}</h2>
            <p class="text-secondary mb-0">{{ $termo !== '' ? 'Tente pesquisar com outro nome.' : 'Os cadastros aparecerão aqui.' }}</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-striped mb-0 align-middle" data-bs-theme="dark">
                <thead><tr><th>Pessoa</th><th>Cargo</th><th>Data do cadastro</th><th class="text-end">Ações</th></tr></thead>
                <tbody>
                    @foreach ($funcionarios as $funcionario)
                        @php($fotoUrl = $funcionario->foto_path ? route('admin.funcionarios.photo', $funcionario) : asset('images/person-placeholder.svg'))
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <button class="border-0 bg-transparent p-0 flex-shrink-0" type="button" data-bs-toggle="modal" data-bs-target="#photo-modal" data-photo-url="{{ $fotoUrl }}" data-person-name="{{ $funcionario->nome }}" aria-label="Ampliar foto de {{ $funcionario->nome }}">
                                        <img class="rounded-circle border object-fit-cover" src="{{ $fotoUrl }}" alt="Foto de {{ $funcionario->nome }}" width="48" height="48" loading="lazy">
                                    </button>
                                    <div class="min-w-0">
                                        <div class="fw-semibold text-break">{{ $funcionario->nome }}</div>
                                        <div class="small text-secondary text-break">{{ $funcionario->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $funcionario->cargo }}</td>
                            <td><time datetime="{{ $funcionario->created_at->toIso8601String() }}">{{ $funcionario->created_at->format('d/m/Y H:i') }}</time></td>
                            <td>
                                <div class="d-flex justify-content-end gap-2">
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.funcionarios.edit', $funcionario) }}"><i class="bi bi-pencil me-sm-1" aria-hidden="true"></i><span class="d-none d-sm-inline">Editar</span></a>
                                    <form method="POST" action="{{ route('admin.funcionarios.destroy', $funcionario) }}" data-confirm="Excluir este cadastro e a foto associada?">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit"><i class="bi bi-trash me-sm-1" aria-hidden="true"></i><span class="d-none d-sm-inline">Excluir</span></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if ($funcionarios->hasPages()) <div class="mt-4">{{ $funcionarios->links() }}</div> @endif
    @endif
</div>

<div class="modal fade" id="photo-modal" tabindex="-1" aria-labelledby="photo-modal-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="photo-modal-title">Foto</h2>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body text-center"><img class="img-fluid rounded" id="photo-modal-image" src="" alt=""></div>
        </div>
    </div>
</div>
@push('scripts')
<script>
    document.getElementById('photo-modal')?.addEventListener('show.bs.modal', (event) => {
        const trigger = event.relatedTarget;
        const image = document.getElementById('photo-modal-image');
        const name = trigger?.dataset.personName ?? 'Pessoa';
        image.src = trigger?.dataset.photoUrl ?? '';
        image.alt = `Foto de ${name}`;
        document.getElementById('photo-modal-title').textContent = name;
    });
</script>
@endpush
@endsection
