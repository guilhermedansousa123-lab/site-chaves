@extends('layouts.app')

@section('title', 'Cadastro de usuário')

@section('content')
<div class="row justify-content-center d-flex">
    <div class="col-12 col-lg-10 rounded shadow-lg p-3 p-md-4 mb-5 mt-2 bg-body-tertiary auth-register-panel">
        <h1 class="h2 text-center mt-3 mb-4">Cadastro de usuário</h1>

        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            <div class="row justify-content-center g-3">
                <div class="col-12 col-md-6">
                    <label for="name" class="form-label">Nome</label>
                    <input type="text" class="form-control form-control-sm @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Digite seu nome" autocomplete="name" maxlength="255" required autofocus>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12 col-md-6">
                    <label for="email" class="form-label">E-mail</label>
                    <input type="email" class="form-control form-control-sm @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="Digite seu e-mail" autocomplete="email" maxlength="255" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12 col-md-6">
                    <label for="password" class="form-label">Senha</label>
                    <input type="password" class="form-control form-control-sm @error('password') is-invalid @enderror" id="password" name="password" placeholder="Digite sua senha" autocomplete="new-password" minlength="8" required>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12 col-md-6">
                    <label for="password_confirmation" class="form-label">Confirme a senha</label>
                    <input type="password" class="form-control form-control-sm" id="password_confirmation" name="password_confirmation" placeholder="Confirme sua senha" autocomplete="new-password" minlength="8" required>
                </div>
                <div class="col-12 col-md-4 mt-4 d-flex justify-content-center">
                    <button type="submit" class="btn btn-primary w-100">Cadastrar usuário</button>
                </div>
            </div>
        </form>

        <p class="small text-center mt-4 mb-0">Já tem uma conta? <a href="{{ route('login') }}">Entrar</a></p>
    </div>
</div>
@endsection
