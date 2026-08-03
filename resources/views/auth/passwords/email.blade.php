@extends('layouts.app')

@section('title', 'Restablecer Contraseña - Control de Ausencias')
@section('auth-layout', true)

@section('content')
<div class="login-wrapper">
    <div class="login-card">
        <div class="login-header">
            <div class="login-logo">
                <img src="{{ asset('images/logo_colegio.jpg') }}" alt="Logo Liceo Nicolás Aguilar Murillo" style="width: 130px; height: auto; border-radius: 12px; box-shadow: 0 6px 15px rgba(0,0,0,0.2);">
            </div>
            <h2>Recuperar Contraseña</h2>
            <p>Ingresa tu correo registrado para enviarte un enlace de recuperación</p>
        </div>

        @if (session('status'))
            <div style="background-color: rgba(16, 185, 129, 0.12); color: HSL(142, 71%, 45%); border: 1px solid HSL(142, 71%, 45%); border-radius: var(--border-radius-sm); padding: 0.75rem; font-size: 0.85rem; margin-bottom: 1.5rem; font-weight: 500;">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div style="background-color: var(--status-a-bg); color: var(--status-a); border: 1px solid var(--status-a); border-radius: var(--border-radius-sm); padding: 0.75rem; font-size: 0.85rem; margin-bottom: 1.5rem; font-weight: 500;">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ url('/password/email') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="correo" class="form-label">Correo Electrónico</label>
                <div class="input-icon-wrapper">
                    <span class="input-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    </span>
                    <input type="email" name="correo" id="correo" class="form-input" placeholder="correo@ejemplo.com" value="{{ old('correo') }}" required>
                </div>
            </div>

            <button type="submit" class="btn-login" style="margin-top: 0.5rem;">Enviar Enlace</button>
        </form>

        <div style="text-align: center; margin-top: 1.5rem;">
            <a href="{{ route('login') }}" style="font-size: 0.85rem; color: #2C4D73; font-weight: 600; display: inline-flex; align-items: center; gap: 0.4rem; transition: var(--transition-smooth);">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                Volver al inicio de sesión
            </a>
        </div>
    </div>
</div>
@endsection
