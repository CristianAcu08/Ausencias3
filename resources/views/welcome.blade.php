@extends('layouts.app')

@section('title', 'Login - Control de Ausencias')
@section('auth-layout', true)

@section('content')
<div class="login-wrapper">
    <div class="login-card">
        <div class="login-header">
            <div class="login-logo">
                <img src="{{ asset('images/logo_colegio.jpg') }}" alt="Logo Liceo Nicolás Aguilar Murillo" style="width: 130px; height: auto; border-radius: 12px; box-shadow: 0 6px 15px rgba(0,0,0,0.2);">
            </div>
            <h2>Control de Asistencia</h2>
            <p>Ingresa tus credenciales para acceder</p>
        </div>

        @if (session('status'))
            <div style="background-color: rgba(16, 185, 129, 0.12); color: HSL(142, 71%, 45%); border: 1px solid HSL(142, 71%, 45%); border-radius: var(--radius); padding: 0.75rem; font-size: 0.85rem; margin-bottom: 1.5rem; font-weight: 500;">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div style="background-color: var(--status-a-bg); color: var(--status-a); border: 1px solid var(--status-a); border-radius: var(--radius); padding: 0.75rem; font-size: 0.85rem; margin-bottom: 1.5rem; font-weight: 500;">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="usuario" class="form-label">Usuario</label>
                <div class="input-icon-wrapper">
                    <span class="input-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </span>
                    <input type="text" name="usuario" id="usuario" class="form-input" placeholder="Ingresa tu usuario" value="{{ old('usuario') }}" required>
                </div>
            </div>

            <div class="form-group">
                <label for="contrasena" class="form-label">Contraseña</label>
                <div class="input-icon-wrapper">
                    <span class="input-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    </span>
                    <input type="password" name="contrasena" id="contrasena" class="form-input form-input-password" placeholder="••••••••" required>
                    <button type="button" class="btn-toggle-password" tabindex="-1" aria-label="Mostrar/Ocultar contraseña">
                        <svg class="eye-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        <svg class="eye-icon-off" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                            <line x1="1" y1="1" x2="23" y2="23"></line>
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-login">Iniciar Sesión</button>
        </form>

        <div style="text-align: center; margin-top: 1.5rem;">
            <a href="{{ url('/password/reset') }}" style="font-size: 0.85rem; color: #2C4D73; font-weight: 600; text-decoration: none; transition: var(--transition-smooth);">
                ¿Olvidaste tu contraseña?
            </a>
        </div>
    </div>
</div>
@endsection
