@extends('layouts.app')

@section('title', 'Cadastrar pessoa')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8 col-xl-7">
        <div class="card p-4 p-md-5">
            <div class="text-center mb-4">
                <span class="brand-mark"><i class="bi bi-person-plus-fill" aria-hidden="true"></i></span>
                <h1 class="h3 fw-bold mt-3 mb-1">Cadastrar pessoa</h1>
                <p class="page-subtitle mb-0">Preencha os dados com um e-mail ainda não cadastrado. Se quiser incluir uma foto, selecione o arquivo antes de enviar.</p>
            </div>

            @if (session('status')) <div class="alert alert-success" role="status">{{ session('status') }}</div> @endif

            <form method="POST" action="{{ route('funcionarios.public.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="nome">Nome completo</label>
                        <input class="form-control @error('nome') is-invalid @enderror" id="nome" name="nome" type="text" value="{{ old('nome') }}" autocomplete="name" maxlength="255" required autofocus>
                        @error('nome') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="email">E-mail</label>
                        <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="255" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="cargo">Cargo</label>
                        <input class="form-control @error('cargo') is-invalid @enderror" id="cargo" name="cargo" type="text" value="{{ old('cargo') }}" maxlength="255" required>
                        @error('cargo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="password">Senha</label>
                        <input class="form-control @error('password') is-invalid @enderror" id="password" name="password" type="password" autocomplete="new-password" minlength="8" required>
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="password_confirmation">Confirmar senha</label>
                        <input class="form-control @error('password') is-invalid @enderror" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="foto">Foto</label>
                        <input class="form-control @error('foto') is-invalid @enderror" id="foto" name="foto" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                        <div class="form-text">JPG, JPEG, PNG ou WEBP; tamanho máximo de 2 MB.</div>
                        @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <button class="btn btn-primary w-100 mt-4" type="submit"><i class="bi bi-check-lg me-1" aria-hidden="true"></i>Cadastrar pessoa</button>
            </form>
            <div class="d-flex flex-wrap justify-content-center gap-2 mt-4">
                <a class="btn btn-outline-secondary" href="{{ route('register') }}"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Voltar</a>
                <a class="btn btn-outline-primary" href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right me-1" aria-hidden="true"></i>Entrar</a>
                <a class="btn btn-primary" href="{{ route('admin.login') }}"><i class="bi bi-shield-lock me-1" aria-hidden="true"></i>Login do administrador</a>
            </div>
        </div>
    </div>
</div>
@endsection
