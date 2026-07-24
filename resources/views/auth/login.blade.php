@extends('layouts.app')

@section('title', 'Iniciar Sesión')

@section('content')
<div class="auth-card bg-white p-4 p-md-5">
    <div class="text-center mb-4">
        <i class="fas fa-tools fa-3x text-primary mb-3"></i>
        <h3 class="fw-bold">Taller Automotriz</h3>
        <p class="text-muted">Inicia sesión para continuar</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ $errors->first() }}
        </div>
    @endif

    <!-- IMPORTANTE: action="{{ route('login') }}" -->
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label for="username" class="form-label">Usuario</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-user"></i></span>
                <input type="text" class="form-control @error('username') is-invalid @enderror" 
                       id="username" name="username" value="{{ old('username') }}" 
                       placeholder="Ingresa tu usuario" required autofocus>
                @error('username')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Contraseña</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                       id="password" name="password" placeholder="Ingresa tu contraseña" required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="remember" name="remember">
            <label class="form-check-label" for="remember">Recordarme</label>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2">
            <i class="fas fa-sign-in-alt me-2"></i>Iniciar Sesión
        </button>
    </form>

    <hr class="my-4">
    <div class="text-center text-muted small">
        <p class="mb-0">Sistema de Gestión de Taller Automotriz</p>
        <p class="mb-0">Usuarios de prueba: admin / admin123 | user / user123</p>
    </div>
</div>
@endsection