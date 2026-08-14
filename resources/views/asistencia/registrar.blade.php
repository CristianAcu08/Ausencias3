@extends('layouts.app')

@php
    // Obtener el nombre completo de la sección (ej. "7-1" -> "Séptimo Uno")
    $nivel = $asignacion->seccion->nivel;
    $nombre = $asignacion->seccion->nombre_seccion;
    $nombre_completo_seccion = $nivel;
    
    $parts = explode('-', $nombre);
    if (count($parts) == 2) {
        $num = $parts[1];
        $numWords = [
            '1' => 'Uno', '2' => 'Dos', '3' => 'Tres', '4' => 'Cuatro', '5' => 'Cinco',
            '6' => 'Seis', '7' => 'Siete', '8' => 'Ocho', '9' => 'Nueve'
        ];
        $nombre_completo_seccion .= ' ' . ($numWords[$num] ?? $num);
    } else {
        $nombre_completo_seccion .= ' ' . $nombre;
    }
@endphp

@section('title', 'Asistencia — ' . $nombre_completo_seccion . ' (' . $asignacion->materia->nombre . ') - Control de Ausencias')
@section('page-title')
    Asistencia — {{ $nombre_completo_seccion }} ({{ $asignacion->materia->nombre }})
@endsection

@section('content')
<!-- Botón Volver -->
<a href="{{ route('asistencia.control', $asignacion->id_asignacion) }}" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1.25rem; border-radius: 20px; font-weight: 600; font-family: var(--font-heading); box-shadow: 0 2px 8px rgba(0,0,0,0.05); background: white; border: 1px solid var(--border-subtle); color: var(--text-secondary); margin-bottom: 1.5rem;">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
    Volver a opciones
</a>

<div class="glass-card" style="padding: 2rem; border-radius: 16px; background-color: var(--bg-glass); box-shadow: var(--shadow-main); margin-bottom: 2rem;">
    
    <!-- Encabezado de la Sección -->
    <div style="border-left: 5px solid var(--accent-primary); padding-left: 1rem; display: flex; align-items: center; gap: 1rem; margin-bottom: 2rem;">
        <div style="background-color: var(--status-a-bg); color: var(--status-a); font-size: 1.3rem; font-weight: 800; padding: 0.5rem 1.25rem; border-radius: 8px; font-family: var(--font-heading);">
            {{ $nombre }}
        </div>
        <div>
            <h2 style="font-size: 1.35rem; font-weight: 800; margin: 0; color: var(--text-primary);">{{ $nombre_completo_seccion }}</h2>
            <p style="font-size: 0.82rem; color: var(--text-muted); margin: 0.2rem 0 0 0;">Materia: <strong>{{ $asignacion->materia->nombre }}</strong> ({{ $asignacion->materia->codigo }}) | Año lectivo {{ $activePeriod->anio ?? $asignacion->seccion->anio_lectivo }}</p>
        </div>
    </div>

    <!-- Controles (Fecha + Acciones Masivas) -->
    <div style="display: flex; justify-content: space-between; align-items: flex-end; gap: 1.5rem; margin-bottom: 2rem; flex-wrap: wrap;">
        <!-- Selector de fecha -->
        <div style="display: flex; flex-direction: column; gap: 0.4rem;">
            <label for="att-full-date" style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary);">Fecha de Registro</label>
            <input type="date" id="att-full-date" 
                   min="{{ ($activePeriod->anio ?? date('Y')) }}-01-01" 
                   max="{{ ($activePeriod->anio ?? date('Y')) }}-12-31" 
                   style="padding: 0.55rem 1rem; border-radius: 8px; border: none; background-color: #CBE0F2; color: #0D2B52; font-weight: 600; outline: none; cursor: pointer; font-size: 0.9rem;">
        </div>

        <!-- Botones Masivos -->
        <div style="display: flex; gap: 0.75rem;">
            <button type="button" class="btn btn-secondary" id="btn-full-mass-p" style="border: 1px solid var(--border-subtle); background: white; color: var(--text-secondary); padding: 0.6rem 1.25rem; border-radius: 8px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 0.4rem; font-size: 0.9rem;">
                ✓ Todos Presentes
            </button>
            <button type="button" class="btn btn-secondary" id="btn-full-mass-a" style="border: 1px solid var(--border-subtle); background: white; color: var(--status-a); padding: 0.6rem 1.25rem; border-radius: 8px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 0.4rem; font-size: 0.9rem;">
                ✗ Todos Ausentes
            </button>
        </div>
    </div>

    <!-- Lista de Estudiantes -->
    <div class="attendance-grid" id="att-students-list">
        @forelse($estudiantes as $estudiante)
            @php
                // Generar iniciales del alumno
                $iniciales = strtoupper(substr($estudiante->nombre, 0, 1) . substr($estudiante->apellido, 0, 1));
                
                // Color de avatar consistente basado en el ID
                $colors = ['#FCE4D6', '#FFF2CC', '#E2F0D9', '#D9E1F2', '#E1D5E7'];
                $textColors = ['#C55A11', '#7F6000', '#385723', '#1F4E79', '#601F79'];
                $colIndex = $estudiante->id_estudiante % count($colors);
                $avatarBg = $colors[$colIndex];
                $avatarText = $textColors[$colIndex];
            @endphp
            <div class="attendance-row" data-student-id="{{ $estudiante->id_estudiante }}">
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <!-- Avatar Redondo -->
                    <div style="width: 42px; height: 42px; border-radius: 50%; background-color: {{ $avatarBg }}; color: {{ $avatarText }}; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.95rem; font-family: var(--font-heading);">
                        {{ $iniciales }}
                    </div>
                    <!-- Nombre e ID -->
                    <div class="attendance-student-details">
                        <span class="student-fullname">{{ $estudiante->nombre }} {{ $estudiante->apellido }}</span>
                        <span class="student-id-sub">{{ $estudiante->cedula }}</span>
                    </div>
                </div>

                <!-- Selector de Estado Circular -->
                <div class="state-selector">
                    <button class="btn-state active" data-state="P" title="Presente">P</button>
                    <button class="btn-state" data-state="A" title="Ausente">A</button>
                    <button class="btn-state" data-state="T" title="Tarde">T</button>
                    <button class="btn-state" data-state="J" title="Justificada">J</button>
                </div>
            </div>
        @empty
            <p style="text-align:center; color:var(--text-muted); padding:2rem 0;">No hay estudiantes matriculados en esta sección.</p>
        @endforelse
    </div>

    <!-- Footer de Asistencia (Contadores y Guardar) -->
    <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--border-subtle); padding-top: 1.5rem; margin-top: 2rem; flex-wrap: wrap; gap: 1rem;">
        <!-- Contadores dinámicos -->
        <div id="att-full-count" style="display: flex; gap: 1.5rem; font-size: 0.9rem; font-family: var(--font-heading);">
            <span style="color:var(--status-p)"><strong>0</strong> Presentes</span>
            <span style="color:var(--status-a)"><strong>0</strong> Ausentes</span>
            <span style="color:var(--status-t)"><strong>0</strong> Tardías</span>
            <span style="color:var(--status-j)"><strong>0</strong> Justificados</span>
        </div>

        <!-- Botón Guardar -->
        <button type="button" class="btn" id="btn-full-save" style="background-color: var(--accent-primary); color: white; border: none; border-radius: 8px; padding: 0.65rem 1.75rem; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 0.5rem; font-family: var(--font-heading); box-shadow: 0 4px 12px rgba(74, 133, 223, 0.2);">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
            Guardar Asistencia
        </button>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dateInput = document.getElementById('att-full-date');
    const listContainer = document.getElementById('att-students-list');
    const countContainer = document.getElementById('att-full-count');
    const btnSave = document.getElementById('btn-full-save');

    // 1. Establecer fecha por defecto de hoy (ajustada al año lectivo activo si difiere)
    const activeYear = {{ $activePeriod->anio ?? date('Y') }};
    const today = new Date();
    let defaultDate = today;

    if (today.getFullYear() !== activeYear) {
        defaultDate = new Date(activeYear, today.getMonth(), today.getDate());
        if (isNaN(defaultDate.getTime())) {
            defaultDate = new Date(activeYear, 0, 1);
        }
    }

    const formatDateInput = (dateObj) => {
        const y = dateObj.getFullYear();
        const m = String(dateObj.getMonth() + 1).padStart(2, '0');
        const d = String(dateObj.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    };
    dateInput.value = formatDateInput(defaultDate);

    // 2. Función para actualizar contadores en el cliente
    function updateCounters() {
        let p = 0, a = 0, t = 0, j = 0;
        document.querySelectorAll('.attendance-row').forEach(row => {
            const activeBtn = row.querySelector('.btn-state.active');
            if (activeBtn) {
                const state = activeBtn.getAttribute('data-state');
                if (state === 'P') p++;
                else if (state === 'A') a++;
                else if (state === 'T') t++;
                else if (state === 'J') j++;
            }
        });

        countContainer.innerHTML = `
            <span style="color:var(--status-p)"><strong>${p}</strong> Presentes</span>
            <span style="color:var(--status-a)"><strong>${a}</strong> Ausentes</span>
            <span style="color:var(--status-t)"><strong>${t}</strong> Tardías</span>
            <span style="color:var(--status-j)"><strong>${j}</strong> Justificados</span>
        `;
    }

    // 3. Vincular clics en botones de estado (P, A, T, J)
    function bindStateClickEvents() {
        document.querySelectorAll('.btn-state').forEach(btn => {
            btn.addEventListener('click', function() {
                const parent = this.closest('.state-selector');
                parent.querySelectorAll('.btn-state').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                updateCounters();
            });
        });
    }

    bindStateClickEvents();
    updateCounters();

    // 4. Cambiar de fecha y cargar asistencia guardada anteriormente
    async function loadSavedAttendance() {
        const fecha = dateInput.value;
        if (!fecha) return;

        try {
            const response = await fetch(`/asistencia/historial/{{ $asignacion->id_asignacion }}?fecha=${fecha}`);
            if (!response.ok) throw new Error('Error al cargar historial');
            const data = await response.json();

            // Si hay registros previos
            if (data.length > 0) {
                document.querySelectorAll('.attendance-row').forEach(row => {
                    const studentId = parseInt(row.getAttribute('data-student-id'));
                    const rec = data.find(x => x.id_estudiante === studentId);
                    
                    if (rec) {
                        const statusVal = rec.estado_asistencia;
                        // Mapear string a inicial
                        let initial = 'P';
                        if (statusVal === 'Ausente') initial = 'A';
                        else if (statusVal === 'Tarde') initial = 'T';
                        else if (statusVal === 'Justificada') initial = 'J';

                        const stateSelector = row.querySelector('.state-selector');
                        stateSelector.querySelectorAll('.btn-state').forEach(b => {
                            if (b.getAttribute('data-state') === initial) {
                                b.classList.add('active');
                            } else {
                                b.classList.remove('active');
                            }
                        });
                    }
                });
            } else {
                // Si no hay registros previos, restablecer todos a Presente (P) por defecto
                document.querySelectorAll('.attendance-row').forEach(row => {
                    const stateSelector = row.querySelector('.state-selector');
                    stateSelector.querySelectorAll('.btn-state').forEach(b => {
                        if (b.getAttribute('data-state') === 'P') {
                            b.classList.add('active');
                        } else {
                            b.classList.remove('active');
                        }
                    });
                });
            }

            updateCounters();

        } catch (error) {
            console.error('Error al cargar asistencia:', error);
        }
    }

    dateInput.addEventListener('change', loadSavedAttendance);

    // Cargar historial de hoy inicialmente (por si ya se registró)
    loadSavedAttendance();

    // 5. Botones de acciones masivas
    document.getElementById('btn-full-mass-p').addEventListener('click', function() {
        document.querySelectorAll('.attendance-row').forEach(row => {
            const selector = row.querySelector('.state-selector');
            selector.querySelectorAll('.btn-state').forEach(b => {
                if (b.getAttribute('data-state') === 'P') b.classList.add('active');
                else b.classList.remove('active');
            });
        });
        updateCounters();
    });

    document.getElementById('btn-full-mass-a').addEventListener('click', function() {
        document.querySelectorAll('.attendance-row').forEach(row => {
            const selector = row.querySelector('.state-selector');
            selector.querySelectorAll('.btn-state').forEach(b => {
                if (b.getAttribute('data-state') === 'A') b.classList.add('active');
                else b.classList.remove('active');
            });
        });
        updateCounters();
    });

    // 6. Enviar datos de asistencia a guardar (AJAX)
    btnSave.addEventListener('click', async function() {
        const fecha = dateInput.value;
        if (!fecha) {
            alert('Por favor selecciona una fecha válida.');
            return;
        }

        const records = [];
        document.querySelectorAll('.attendance-row').forEach(row => {
            const studentId = parseInt(row.getAttribute('data-student-id'));
            const activeBtn = row.querySelector('.btn-state.active');
            if (activeBtn) {
                records.push({
                    id_estudiante: studentId,
                    estado: activeBtn.getAttribute('data-state')
                });
            }
        });

        if (records.length === 0) {
            alert('No hay registros de asistencia que guardar.');
            return;
        }

        btnSave.disabled = true;
        btnSave.innerText = 'Guardando...';

        try {
            const response = await fetch('/asistencia/guardar', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSR-Origin': window.location.origin,
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    id_asignacion: {{ $asignacion->id_asignacion }},
                    fecha: fecha,
                    records: records
                })
            });

            if (!response.ok) throw new Error('Error al guardar');
            
            const result = await response.json();
            if (result.success) {
                alert('¡Asistencia guardada exitosamente!');
            } else {
                alert('Ocurrió un error al guardar la asistencia.');
            }

        } catch (error) {
            console.error('Error al guardar asistencia:', error);
            alert('Ocurrió un error de red al intentar guardar la asistencia.');
        } finally {
            btnSave.disabled = false;
            btnSave.innerHTML = `
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                Guardar Asistencia
            `;
        }
    });
});
</script>
@endsection
