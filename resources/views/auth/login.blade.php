@extends('layouts.app')

@section('title', request()->routeIs('admin.login') ? 'Login do administrador' : 'Login')

@section('content')
<section class="auth-login-panel rounded p-3 bg-light shadow-sm" aria-labelledby="login-title">
    <h1 class="h3 text-center mb-4" id="login-title">{{ request()->routeIs('admin.login') ? 'Login do administrador' : 'Login' }}</h1>

    <form method="POST" action="{{ request()->routeIs('admin.login') ? route('admin.login.store') : route('login.store') }}">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">E-mail</label>
            <input type="email" class="form-control form-control-sm @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" aria-describedby="email-help" autocomplete="username" required autofocus>
            <div id="email-help" class="form-text">Acesse sua conta do Controle de Chaves.</div>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Senha</label>
            <input type="password" class="form-control form-control-sm @error('password') is-invalid @enderror" id="password" name="password" autocomplete="current-password" required>
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="remember" name="remember" value="1">
            <label class="form-check-label" for="remember">Manter conectado</label>
        </div>
        <button type="submit" class="btn btn-primary" id="entrar">Entrar</button>
    </form>

    @unless (request()->routeIs('admin.login'))
        <p class="small mt-3 mb-0">Ainda não tem uma conta? <a href="{{ route('register') }}">Cadastre-se</a></p>
    @endunless
</section>
@endsection
