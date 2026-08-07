@extends('layouts.app')

@section('title', 'Gestión de Secciones - Control de Ausencias')
@section('page-title', 'Gestión de Secciones')

@section('content')
<div class="glass-card">
    <div style="margin-bottom: 2rem;">
        <h3 style="margin-bottom: 0.5rem; color: var(--text-primary); font-family: var(--font-heading); font-size: 1.5rem;">Mis Secciones Asignadas</h3>
        <p style="color: var(--text-secondary); font-size: 0.9rem;">Selecciona una sección para registrar asistencia o justificar ausencias.</p>
    </div>

    <!-- Buscador superior -->
    <div class="table-header-row" style="margin-bottom: 2rem;">
        <div class="search-box" style="max-width: 100%;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="text" placeholder="Buscar por código o nombre..." style="width: 100%;">
        </div>
    </div>

    @if($asignaciones->isEmpty())
        <div style="text-align: center; padding: 4rem 2rem; background: var(--bg-primary); border-radius: var(--border-radius-lg); border: 1px solid var(--border-subtle);">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color: var(--text-muted); margin-bottom: 1rem;"><path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z"/><path d="M12 8v4"/><path d="M12 16h.01"/></svg>
            <p style="color: var(--text-primary); font-weight: 600; font-size: 1.1rem; margin-bottom: 0.25rem;">No tienes secciones asignadas</p>
            <p style="color: var(--text-muted); font-size: 0.85rem;">Comunícate con el Administrador para que realice tus asignaciones correspondientes.</p>
        </div>
    @else
        <div class="teacher-cards-grid">
            @foreach($asignaciones as $index => $asignacion)
                @php
                    // Mapear los colores del prototipo
                    $colors = [
                        '#6366F1', // Indigo (7-1)
                        '#10B981', // Esmeralda (8-1)
                        '#F97316', // Naranja (9-1)
                        '#D97706', // Oro/Ámbar (10-1)
                        '#EC4899', // Rosado (11-1)
                        '#2563EB'  // Azul (12-1)
                    ];
                    $color = $colors[$index % count($colors)];

                    // Nivel descriptivo dinámico
                    $nombreSec = $asignacion->seccion->nombre_seccion;
                    $partes = explode('-', $nombreSec);
                    $numNivel = $partes[0] ?? '';
                    $numGrupo = $partes[1] ?? '';
                    $nivelesDesc = [
                        '7' => 'Sétimo', '8' => 'Octavo', '9' => 'Noveno',
                        '10' => 'Décimo', '11' => 'Undécimo', '12' => 'Duodécimo'
                    ];
                    $gruposMap = [
                        '1' => 'Uno', '2' => 'Dos', '3' => 'Tres', '4' => 'Cuatro', '5' => 'Cinco', '6' => 'Seis'
                    ];
                    $nivelDesc = isset($nivelesDesc[$numNivel]) ? ($nivelesDesc[$numNivel] . ' ' . ($gruposMap[$numGrupo] ?? $numGrupo)) : ($asignacion->seccion->nivel . ' ' . $numGrupo);
                @endphp
                <div class="teacher-sec-card" onclick="window.location.href='{{ route('asistencia.control', $asignacion->id_asignacion) }}'">
                    <div class="teacher-sec-color" style="background-color: {{ $color }};">
                        <div class="teacher-sec-icon-ph" style="display: flex; align-items: center; justify-content: center; color: white;">
                            <!-- Icono de Carpeta SVG -->
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
                        </div>
                    </div>
                    <div class="teacher-sec-info">
                        <div class="teacher-sec-id" style="display: flex; justify-content: space-between; align-items: baseline; gap: 0.5rem; width: 100%;">
                            <span>{{ $asignacion->seccion->nombre_seccion }}</span>
                            <span style="font-size: 0.75rem; font-weight: normal; color: var(--text-muted); background: var(--bg-primary); padding: 0.1rem 0.35rem; border-radius: 4px;">{{ $asignacion->materia->codigo }}</span>
                        </div>
                        <div class="teacher-sec-grade" style="font-weight: bold; margin-top: 0.25rem;">{{ $asignacion->materia->nombre }}</div>
                        <div class="teacher-sec-name" style="color: {{ $color }}; font-size: 0.8rem; font-weight: 600;">{{ $nivelDesc }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
