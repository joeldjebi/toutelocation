@extends('public.layouts.app')

@section('title', 'Connexion')

@push('styles')
<style>
    .auth-container {
        max-width: 450px;
        margin: 4rem auto;
    }
    .auth-card {
        background: white;
        padding: 2.5rem;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    .auth-header {
        text-align: center;
        margin-bottom: 2rem;
    }
    .auth-logo {
        margin-bottom: 1.5rem;
    }
    .auth-logo img {
        height: 50px;
        width: auto;
        object-fit: contain;
    }
    .auth-header h1 {
        font-size: 2rem;
        color: #2d3748;
        margin-bottom: 0.5rem;
    }
    .auth-header p {
        color: #718096;
    }
    .form-check {
        display: flex;
        align-items: center;
        margin-bottom: 1.5rem;
    }
    .form-check input {
        margin-right: 0.5rem;
    }
    .auth-footer {
        text-align: center;
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 1px solid #e2e8f0;
    }
    .auth-footer a {
        color: #d71514;
        text-decoration: none;
        font-weight: 500;
    }
    .auth-footer a:hover {
        text-decoration: underline;
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-logo">
                    <img src="{{ asset('images/toutelocation.png') }}" alt="Toute Location">
                </div>
                <h1><i class="fas fa-sign-in-alt"></i> Connexion</h1>
                <p>Connectez-vous à votre compte</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul style="margin: 0; padding-left: 1.5rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('public.auth.login') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label">Email *</label>
                    <input type="email"
                           name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}"
                           required
                           autofocus>
                    @error('email')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Mot de passe *</label>
                    <input type="password"
                           name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           required>
                    @error('password')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check">
                    <input type="checkbox" 
                           name="remember" 
                           id="remember"
                           {{ old('remember') ? 'checked' : '' }}>
                    <label for="remember" style="margin: 0; cursor: pointer;">
                        Se souvenir de moi
                    </label>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.875rem; font-size: 1.125rem;">
                    <i class="fas fa-sign-in-alt"></i> Se connecter
                </button>
            </form>

            <div class="auth-footer">
                <p>Vous n'avez pas de compte ? 
                    <a href="{{ route('public.auth.register') }}">Créer un compte</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

