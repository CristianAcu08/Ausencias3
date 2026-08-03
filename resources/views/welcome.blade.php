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
                    <input type="text" name="usuario" id="usuario" class="form-input" placeholder="admin, profesor, guia..." value="{{ old('usuario') }}" required>
                </div>
            </div>

            <div class="form-group">
                <label for="contrasena" class="form-label">Contraseña</label>
                <div class="input-icon-wrapper">
                    <span class="input-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    </span>
                    <input type="password" name="contrasena" id="contrasena" class="form-input" placeholder="••••••••" required>
                </div>
            </div>

            <button type="submit" class="btn-login">Iniciar Sesión</button>
        </form>

        <div class="login-demo-info">
            <details>
                <summary>Ver credenciales de demostración</summary>
                <ul>
                    <li><strong>Administrador:</strong> admin / 123</li>
                    <li><strong>Profesor:</strong> profesor / 123</li>
                    <li><strong>Orientación:</strong> guia / 123</li>
                </ul>
            </details>
        </div>
    </div>
</div>
@endsection
