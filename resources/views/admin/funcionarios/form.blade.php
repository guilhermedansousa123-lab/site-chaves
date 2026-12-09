@extends('layouts.app')

@section('title', $funcionario->exists ? 'Editar cadastro' : 'Novo cadastro')

@section('content')
<div class="mb-4">
    <a class="link-secondary text-decoration-none" href="{{ route('admin.funcionarios.index') }}"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Pessoas cadastradas</a>
    <h1 class="page-title mt-3 mb-1">{{ $funcionario->exists ? 'Editar cadastro' : 'Novo cadastro' }}</h1>
    <p class="page-subtitle mb-0">Preencha os dados da pessoa e, se quiser, selecione uma foto.</p>
</div>

<div class="card p-3 p-md-4">
    <form method="POST" enctype="multipart/form-data" action="{{ $funcionario->exists ? route('admin.funcionarios.update', $funcionario) : route('admin.funcionarios.store') }}">
        @csrf
        @if ($funcionario->exists) @method('PUT') @endif

        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label class="form-label" for="nome">Nome completo</label>
                <input class="form-control @error('nome') is-invalid @enderror" id="nome" name="nome" type="text" value="{{ old('nome', $funcionario->nome) }}" maxlength="255" autocomplete="name" required>
                @error('nome') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label" for="email">E-mail</label>
                <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email', $funcionario->email) }}" maxlength="255" autocomplete="email" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label" for="cargo">Cargo</label>
                <input class="form-control @error('cargo') is-invalid @enderror" id="cargo" name="cargo" type="text" value="{{ old('cargo', $funcionario->cargo) }}" maxlength="255" required>
                @error('cargo') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label" for="senha">Senha {{ $funcionario->exists ? '(opcional)' : '' }}</label>
                <input class="form-control @error('senha') is-invalid @enderror" id="senha" name="senha" type="password" minlength="8" autocomplete="new-password" {{ $funcionario->exists ? '' : 'required' }}>
                <div class="form-text">{{ $funcionario->exists ? 'Deixe em branco para manter a senha atual.' : 'Use pelo menos 8 caracteres.' }}</div>
                @error('senha') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-12">
                <label class="form-label" for="foto">Foto</label>
                <input class="form-control @error('foto') is-invalid @enderror" id="foto" name="foto" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                <div class="form-text">JPG, JPEG, PNG ou WEBP. Tamanho máximo: 2 MB. {{ $funcionario->exists && $funcionario->foto_path ? 'Envie uma nova foto para substituir a atual.' : '' }}</div>
                @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                @if ($funcionario->exists && $funcionario->foto_path)
                    <div class="mt-3"><img class="rounded-circle border object-fit-cover" src="{{ route('admin.funcionarios.photo', $funcionario) }}" alt="Foto atual de {{ $funcionario->nome }}" width="88" height="88"></div>
                @endif
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2 justify-content-end mt-4">
            <a class="btn btn-outline-secondary" href="{{ route('admin.funcionarios.index') }}">Cancelar</a>
            <button class="btn btn-primary" type="submit">{{ $funcionario->exists ? 'Salvar alterações' : 'Cadastrar pessoa' }}</button>
        </div>
    </form>
</div>
@endsection
