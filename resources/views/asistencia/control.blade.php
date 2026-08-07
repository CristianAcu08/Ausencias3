@extends('layouts.app')

@section('title', 'Control de Asistencia - Control de Ausencias')
@section('page-title', 'Control de Asistencia')

@section('content')
<div style="display: flex; flex-direction: column; align-items: center; justify-content: center; width: 100%; margin-top: 1rem;">
    
    <!-- Carpeta / Badge de la Sección -->
    <div style="background-color: #E2F0D9; color: #385723; padding: 0.75rem 2.5rem; border-radius: 30px; font-weight: 700; font-size: 1.5rem; display: inline-flex; align-items: center; gap: 0.75rem; box-shadow: 0 4px 10px rgba(0,0,0,0.05); margin-bottom: 3rem; font-family: var(--font-heading); flex-direction: column; text-align: center;">
        <div style="display: flex; align-items: center; gap: 0.75rem;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
            Sección {{ $asignacion->seccion->nombre_seccion }}
        </div>
        <div style="font-size: 1rem; font-weight: 600; color: #5B7F49; margin-top: 0.25rem;">
            {{ $asignacion->materia->nombre }} ({{ $asignacion->materia->codigo }})
        </div>
    </div>

    <!-- Contenedor de las dos opciones -->
    <div style="display: flex; flex-direction: row; gap: 2.5rem; width: 100%; max-width: 840px; margin-bottom: 3rem; flex-wrap: wrap; justify-content: center;">
        
        <!-- Tarjeta 1: Tomar Asistencia -->
        <div class="glass-card" style="flex: 1; min-width: 320px; border-top: 5px solid #10B981; border-radius: 12px; display: flex; flex-direction: column; align-items: center; padding: 3rem 2rem; text-align: center; box-shadow: 0 8px 24px rgba(0,0,0,0.04); transition: transform 0.2s ease;">
            <div style="width: 70px; height: 70px; border-radius: 50%; background-color: #E6F7F0; display: flex; align-items: center; justify-content: center; color: #10B981; margin-bottom: 1.5rem;">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <h3 style="font-size: 1.3rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.5rem; font-family: var(--font-heading);">Tomar asistencia</h3>
            <p style="color: var(--text-secondary); font-size: 0.9rem; line-height: 1.4; margin-bottom: 2rem; flex-grow: 1;">Registrá la asistencia de los estudiantes para el día de hoy</p>
            <a href="{{ route('asistencia.registrar', $asignacion->id_asignacion) }}" class="btn" style="background-color: #10B981; color: white; width: 100%; justify-content: center; padding: 0.75rem; border-radius: 8px; font-weight: 700; border: none; cursor: pointer;">Ir a asistencia</a>
        </div>

        <!-- Tarjeta 2: Justificar Ausencia -->
        <div class="glass-card" style="flex: 1; min-width: 320px; border-top: 5px solid #C57D22; border-radius: 12px; display: flex; flex-direction: column; align-items: center; padding: 3rem 2rem; text-align: center; box-shadow: 0 8px 24px rgba(0,0,0,0.04); transition: transform 0.2s ease;">
            <div style="width: 70px; height: 70px; border-radius: 50%; background-color: #FDF3E6; display: flex; align-items: center; justify-content: center; color: #C57D22; margin-bottom: 1.5rem;">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            </div>
            <h3 style="font-size: 1.3rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.5rem; font-family: var(--font-heading);">Justificar ausencia</h3>
            <p style="color: var(--text-secondary); font-size: 0.9rem; line-height: 1.4; margin-bottom: 2rem; flex-grow: 1;">Agregá una justificación para ausencias registradas anteriormente</p>
            <a href="{{ route('asistencia.justificaciones', $asignacion->id_asignacion) }}" class="btn" style="background-color: #C57D22; color: white; width: 100%; justify-content: center; padding: 0.75rem; border-radius: 8px; font-weight: 700; border: none; cursor: pointer;">Ir a justificaciones</a>
        </div>

    </div>

    <!-- Botón Volver -->
    <a href="{{ route('asistencia.secciones') }}" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 2rem; border-radius: 20px; font-weight: 600; font-family: var(--font-heading); box-shadow: 0 2px 8px rgba(0,0,0,0.05); background: white; border: 1px solid var(--border-subtle); color: var(--text-secondary);">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        Volver a secciones
    </a>

</div>
@endsection
