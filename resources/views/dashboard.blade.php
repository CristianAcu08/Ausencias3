@extends('layouts.app')

@section('title', 'Dashboard - Control de Ausencias')
@section('page-title', 'Dashboard Analítico')

@section('topbar-actions')
<div class="year-selector-container">
    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="var(--text-secondary)" stroke-width="2.5" style="margin-right: 0.1rem;"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
    <form method="GET" action="{{ route('dashboard') }}" id="yearFilterForm" style="display: flex; align-items: center; margin: 0; padding: 0; gap: 0.25rem;">
        <label for="select-year" style="margin: 0; white-space: nowrap;">Año de Consulta:</label>
        <select name="year" id="select-year" class="year-select" onchange="document.getElementById('yearFilterForm').submit();">
            @foreach($yearsList as $y)
                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
            @endforeach
        </select>
    </form>
</div>
@endsection

@section('content')
<div class="dashboard-grid">
    <!-- KPI 1: Estudiantes -->
    <div class="glass-card kpi-card">
        <div class="kpi-icon blue">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <div class="kpi-info">
            <h3>Estudiantes</h3>
            <div class="kpi-value">{{ $totalEstudiantes }}</div>
        </div>
    </div>

    <!-- KPI 2: Secciones -->
    <div class="glass-card kpi-card">
        <div class="kpi-icon violet">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg>
        </div>
        <div class="kpi-info">
            <h3>Secciones</h3>
            <div class="kpi-value">{{ $totalSecciones }}</div>
        </div>
    </div>

    <!-- KPI 3: Asistencia -->
    <div class="glass-card kpi-card">
        <div class="kpi-icon green">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
        </div>
        <div class="kpi-info">
            <h3>% Asistencia</h3>
            <div class="kpi-value">{{ $porcentajeAsistencia }}%</div>
        </div>
    </div>

    <!-- KPI 4: Año Lectivo -->
    <div class="glass-card kpi-card">
        <div class="kpi-icon amber">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div class="kpi-info">
            <h3>Año Lectivo</h3>
            <div class="kpi-value">{{ $year }}</div>
        </div>
    </div>
</div>

<div class="dashboard-charts">
    <!-- Distribución de Asistencia -->
    <div class="glass-card">
        <h3 style="margin-bottom: 1.5rem; color: var(--text-primary);">Distribución de Asistencia ({{ $year }})</h3>
        <div style="display: flex; flex-direction: column; gap: 1.25rem;">
            <div>
                <div style="display: flex; justify-content: space-between; font-size: 0.85rem; font-weight: 600;">
                    <span>Presentes (P)</span>
                    <span>{{ $presentes }} marcados</span>
                </div>
                <div class="attendance-progress-bar">
                    <div class="attendance-progress-fill" style="width: {{ $pctPresentes }}%; background: var(--status-p);"></div>
                </div>
            </div>
            
            <div>
                <div style="display: flex; justify-content: space-between; font-size: 0.85rem; font-weight: 600;">
                    <span>Ausentes (A)</span>
                    <span>{{ $ausentes }} marcados</span>
                </div>
                <div class="attendance-progress-bar">
                    <div class="attendance-progress-fill" style="width: {{ $pctAusentes }}%; background: var(--status-a);"></div>
                </div>
            </div>

            <div>
                <div style="display: flex; justify-content: space-between; font-size: 0.85rem; font-weight: 600;">
                    <span>Tardías (T)</span>
                    <span>{{ $tardias }} marcados</span>
                </div>
                <div class="attendance-progress-bar">
                    <div class="attendance-progress-fill" style="width: {{ $pctTardias }}%; background: var(--status-t);"></div>
                </div>
            </div>

            <div>
                <div style="display: flex; justify-content: space-between; font-size: 0.85rem; font-weight: 600;">
                    <span>Justificados (J)</span>
                    <span>{{ $justificados }} marcados</span>
                </div>
                <div class="attendance-progress-bar">
                    <div class="attendance-progress-fill" style="width: {{ $pctJustificados }}%; background: var(--status-j);"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alertas de Ausentismo -->
    <div class="glass-card">
        <h3 style="margin-bottom: 1.5rem; color: var(--text-primary); display: flex; align-items: center; gap: 0.5rem;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: var(--status-a);"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            Alertas de Ausentismo
        </h3>
        
        @if($alertas->isEmpty())
            <p style="color: var(--text-secondary); font-size: 0.9rem;">No hay alertas de asistencia críticas.</p>
        @else
            <div class="alert-list">
                @foreach($alertas as $alerta)
                    <div class="alert-item">
                        <div class="alert-student-info">
                            <h4>{{ $alerta->estudiante->nombre }} {{ $alerta->estudiante->apellido }}</h4>
                            <p>Cédula: {{ $alerta->estudiante->cedula }} • {{ $alerta->ausencias_count }} Ausencias</p>
                        </div>
                        <span class="alert-badge">Crítico</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
