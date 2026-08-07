@extends('layouts.app')

@php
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

@section('title', 'Justificaciones — ' . $nombre_completo_seccion . ' - Control de Ausencias')
@section('page-title')
    Justificaciones — {{ $nombre_completo_seccion }}
@endsection

@section('content')
<style>
.justify-student-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    padding: 0.9rem 1.1rem;
    border-radius: var(--border-radius-md);
    background: var(--bg-primary);
    border: 1px solid var(--border-subtle);
    transition: var(--transition-smooth);
    flex-wrap: wrap;
    margin-bottom: 0.75rem;
}

.justify-student-card:hover {
    border-color: var(--accent-primary);
    box-shadow: 0 4px 12px rgba(74, 133, 223, 0.08);
}

.justify-card-left {
    display: flex;
    align-items: center;
    gap: 0.85rem;
    flex: 1;
    min-width: 0;
}

.justify-avatar {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 700;
    font-size: 0.9rem;
    flex-shrink: 0;
}

.jus-modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(13, 43, 82, 0.4);
    backdrop-filter: blur(4px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 2000;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.2s ease-in-out;
}

.jus-modal-overlay.active {
    opacity: 1;
    pointer-events: auto;
}

.jus-modal-container {
    background: white;
    border-radius: 12px;
    max-width: 480px;
    width: 90%;
    padding: 1.75rem;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    transform: scale(0.9);
    transition: transform 0.2s ease-in-out;
}

.jus-modal-overlay.active .jus-modal-container {
    transform: scale(1);
}
</style>

<!-- Botón Volver -->
<a href="{{ route('asistencia.control', $asignacion->id_asignacion) }}" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1.25rem; border-radius: 20px; font-weight: 600; font-family: var(--font-heading); box-shadow: 0 2px 8px rgba(0,0,0,0.05); background: white; border: 1px solid var(--border-subtle); color: var(--text-secondary); margin-bottom: 1.5rem;">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
    Volver a opciones
</a>

<!-- CARD 1: Selección diaria y justificaciones -->
<div class="glass-card" style="padding: 2rem; border-radius: 16px; background-color: var(--bg-glass); box-shadow: var(--shadow-main); margin-bottom: 2rem;">
    
    <!-- Filtro de Fecha -->
    <div class="attendance-header-panel" style="margin-bottom: 1.5rem;">
        <div class="attendance-filters">
            <div class="filter-group">
                <label for="jus-date-input" style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); margin-bottom: 0.4rem; display: block;">Fecha</label>
                <input type="date" class="filter-date" id="jus-date-input" style="padding: 0.55rem 1rem; border-radius: 8px; border: none; background-color: #CBE0F2; color: #0D2B52; font-weight: 600; outline: none; cursor: pointer;">
            </div>
        </div>
    </div>

    <!-- Lista de estudiantes con ausencias o tardías -->
    <div id="jus-students-list" style="margin-top: 1.5rem;">
        <!-- Cargado dinámicamente -->
        <p style="text-align:center; color:var(--text-muted); margin: 2rem 0;">Cargando registros...</p>
    </div>
</div>

<!-- CARD 2: Historial anual -->
<div class="glass-card" style="padding: 2rem; border-radius: 16px; background-color: var(--bg-glass); box-shadow: var(--shadow-main);">
    <h3 style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem; font-size: 1.15rem; font-weight: 700; color: var(--text-primary); font-family: var(--font-heading);">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--status-j)" stroke-width="2.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        Historial de Justificaciones ({{ $activePeriod->anio ?? $asignacion->seccion->anio_lectivo }})
    </h3>
    <div id="jus-history-list">
        <!-- Cargado dinámicamente -->
        <p style="text-align:center; color:var(--text-muted); font-size:0.85rem;">Cargando historial...</p>
    </div>
</div>

<!-- Modal de Justificación -->
<div class="jus-modal-overlay" id="justifyModal">
    <div class="jus-modal-container">
        <h3 id="modal-student-title" style="margin-top: 0; font-size: 1.2rem; font-weight: 700; color: var(--text-primary); border-bottom: 1px solid var(--border-subtle); padding-bottom: 0.75rem; font-family: var(--font-heading);">
            Justificar Ausencia
        </h3>
        
        <form id="justify-form" style="margin-top: 1.25rem;">
            <input type="hidden" id="modal-student-id">
            
            <!-- Tipo -->
            <div style="display: flex; flex-direction: column; gap: 0.4rem; margin-bottom: 1.25rem;">
                <label for="modal-justif-type" style="font-size: 0.82rem; font-weight: 600; color: var(--text-secondary);">Tipo de Justificación</label>
                <select id="modal-justif-type" style="padding: 0.6rem 0.85rem; border: 1px solid var(--border-subtle); border-radius: 8px; font-weight: 600; color: var(--text-primary); background: var(--bg-primary); outline: none;" required>
                    <option value="medical">🏥 Médica / Enfermedad</option>
                    <option value="family">👨‍👩‍👧 Asunto Familiar</option>
                    <option value="institutional">🏫 Actividad Institucional</option>
                    <option value="transport">🚌 Transporte</option>
                    <option value="other">📋 Otro Motivo</option>
                </select>
            </div>

            <!-- Motivo -->
            <div style="display: flex; flex-direction: column; gap: 0.4rem; margin-bottom: 1.5rem;">
                <label for="modal-justif-reason" style="font-size: 0.82rem; font-weight: 600; color: var(--text-secondary);">Motivo detallado</label>
                <textarea id="modal-justif-reason" rows="4" style="padding: 0.6rem 0.85rem; border: 1px solid var(--border-subtle); border-radius: 8px; color: var(--text-primary); background: var(--bg-primary); outline: none; resize: none; font-family: var(--font-body); font-size: 0.9rem;" placeholder="Escriba las razones de la justificación..." required></textarea>
            </div>

            <!-- Botones de Acción -->
            <div style="display: flex; justify-content: flex-end; gap: 0.75rem;">
                <button type="button" class="btn btn-secondary" id="btn-modal-cancel" style="padding: 0.55rem 1.25rem; border-radius: 8px; font-weight: 600; cursor: pointer; border: 1px solid var(--border-subtle); background: white; color: var(--text-secondary);">
                    Cancelar
                </button>
                <button type="submit" class="btn" style="padding: 0.55rem 1.5rem; border-radius: 8px; font-weight: 700; cursor: pointer; border: none; background-color: var(--accent-primary); color: white;">
                    Guardar
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dateInput = document.getElementById('jus-date-input');
    const studentsContainer = document.getElementById('jus-students-list');
    const historyContainer = document.getElementById('jus-history-list');
    
    // Modal
    const modalOverlay = document.getElementById('justifyModal');
    const modalForm = document.getElementById('justify-form');
    const modalTitle = document.getElementById('modal-student-title');
    const modalStudentIdInput = document.getElementById('modal-student-id');
    const modalJustifType = document.getElementById('modal-justif-type');
    const modalJustifReason = document.getElementById('modal-justif-reason');
    const btnCancel = document.getElementById('btn-modal-cancel');

    // 1. Establecer fecha por defecto de hoy
    const today = new Date();
    const formatDateInput = (dateObj) => {
        const y = dateObj.getFullYear();
        const m = String(dateObj.getMonth() + 1).padStart(2, '0');
        const d = String(dateObj.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    };
    dateInput.value = formatDateInput(today);

    // Mapeador de tipo
    const justifTypeMap = {
        medical: '🏥 Médica / Enfermedad',
        family: '👨‍👩‍👧 Asunto Familiar',
        institutional: '🏫 Actividad Institucional',
        transport: '🚌 Transporte',
        other: '📋 Otro Motivo'
    };

    // 2. Cargar datos desde el Servidor
    async function loadData() {
        const fecha = dateInput.value;
        if (!fecha) return;

        studentsContainer.innerHTML = `<p style="text-align:center; color:var(--text-muted); margin: 2rem 0;">Cargando registros...</p>`;
        historyContainer.innerHTML = `<p style="text-align:center; color:var(--text-muted); font-size:0.85rem;">Cargando historial...</p>`;

        try {
            const response = await fetch(`/asistencia/justificaciones-datos/{{ $asignacion->id_asignacion }}?fecha=${fecha}`);
            if (!response.ok) throw new Error('Error al cargar datos');
            const data = await response.json();

            const { asistencia_tomada, absences_lates, history } = data;

            // Renderizar Lista de Estudiantes a Justificar
            if (!asistencia_tomada) {
                studentsContainer.innerHTML = `<div class="glass-card" style="border:1px dashed var(--border-subtle); padding: 2rem; border-radius: 8px; text-align: center; color: var(--text-secondary); font-weight: 500;">No hay asistencia registrada para esta sección y fecha.</div>`;
            } else if (absences_lates.length === 0) {
                studentsContainer.innerHTML = `
                    <div style="text-align:center; padding: 2rem 0;">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="var(--status-p)" stroke-width="1.5" style="margin-bottom:0.75rem;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        <p style="color:var(--status-p); font-weight:600; margin: 0;">¡Todos asistieron! No hay ausencias ni tardías para esta fecha.</p>
                    </div>`;
            } else {
                let html = `
                    <div style="margin-bottom:0.75rem; font-size:0.8rem; font-weight:600; color:var(--text-secondary); text-transform:uppercase; letter-spacing:0.05em;">
                        ${absences_lates.length} registro(s) con ausencia o tardía
                    </div>
                    <div style="display:flex; flex-direction:column; gap:0.75rem;">
                `;

                absences_lates.forEach(rec => {
                    const statusColor = rec.estado === 'Ausente' ? 'var(--status-a)' : (rec.estado === 'Tarde' ? 'var(--status-t)' : 'var(--status-j)');
                    const statusLabel = rec.estado;
                    const initials = rec.nombre_completo.split(' ').map(n => n[0]).join('').substring(0, 2).toUpperCase();

                    html += `
                        <div class="justify-student-card">
                            <div class="justify-card-left">
                                <div class="justify-avatar" style="background: linear-gradient(135deg, ${statusColor}88, ${statusColor})">${initials}</div>
                                <div>
                                    <div style="font-weight:700; font-size:0.95rem; color: var(--text-primary);">${rec.nombre_completo}</div>
                                    <div style="font-size:0.78rem; color:var(--text-muted);">${rec.cedula} &bull; <span style="color:${statusColor}; font-weight:600;">${statusLabel}</span></div>
                                    ${rec.estado === 'Justificada' ? `<div style="font-size:0.78rem; color:var(--status-j); margin-top:0.25rem;">✅ ${justifTypeMap[rec.tipo] || '📋'} &mdash; ${rec.motivo}</div>` : ''}
                                </div>
                            </div>
                            <div style="display:flex; gap:0.5rem; flex-shrink:0;">
                                <button type="button" class="btn btn-primary btn-justif-action" style="font-size:0.8rem; padding:0.45rem 0.85rem;" data-id="${rec.id_estudiante}" data-name="${rec.nombre_completo}" data-tipo="${rec.tipo}" data-motivo="${rec.motivo}" data-justified="${rec.estado === 'Justificada'}">
                                    ${rec.estado === 'Justificada' ? '✏️ Editar' : '+ Justificar'}
                                </button>
                                ${rec.estado === 'Justificada' ? `
                                    <button type="button" class="btn btn-secondary btn-delete-justif" style="font-size:0.8rem; padding:0.45rem 0.85rem; color:var(--status-a); border: 1px solid var(--border-subtle); background: white;" data-id="${rec.id_estudiante}">
                                        🗑️ Borrar
                                    </button>
                                ` : ''}
                            </div>
                        </div>
                    `;
                });

                html += `</div>`;
                studentsContainer.innerHTML = html;

                // Vincular eventos de botones
                document.querySelectorAll('.btn-justif-action').forEach(b => {
                    b.addEventListener('click', function() {
                        const studentId = this.getAttribute('data-id');
                        const studentName = this.getAttribute('data-name');
                        const isJustified = this.getAttribute('data-justified') === 'true';
                        
                        modalStudentIdInput.value = studentId;
                        modalTitle.innerText = `Justificar Ausencia - ${studentName}`;
                        
                        if (isJustified) {
                            modalJustifType.value = this.getAttribute('data-tipo');
                            modalJustifReason.value = this.getAttribute('data-motivo');
                        } else {
                            modalJustifType.value = 'medical';
                            modalJustifReason.value = '';
                        }

                        modalOverlay.classList.add('active');
                    });
                });

                document.querySelectorAll('.btn-delete-justif').forEach(b => {
                    b.addEventListener('click', function() {
                        const studentId = this.getAttribute('data-id');
                        
                        Swal.fire({
                            title: '¿Eliminar Justificación?',
                            text: '¿Está seguro de eliminar esta justificación? El estudiante volverá a marcarse como Ausente.',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#EF4444',
                            cancelButtonColor: '#6B7280',
                            confirmButtonText: 'Sí, eliminar',
                            cancelButtonText: 'Cancelar'
                        }).then(async (result) => {
                            if (result.isConfirmed) {
                                try {
                                    const res = await fetch('/asistencia/injustificar', {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json',
                                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                        },
                                        body: JSON.stringify({
                                            id_asignacion: {{ $asignacion->id_asignacion }},
                                            id_estudiante: studentId,
                                            fecha: fecha
                                        })
                                    });

                                    if (!res.ok) throw new Error('Error al injustificar');
                                    
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Eliminado',
                                        text: 'Justificación eliminada con éxito.',
                                        timer: 1500,
                                        showConfirmButton: false
                                    });
                                    loadData();
                                } catch (e) {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: 'No se pudo procesar la solicitud.'
                                    });
                                }
                            }
                        });
                    });
                });
                                console.error(e);
                                alert('Error al procesar la solicitud.');
                            }
                        }
                    });
                });
            }

            // Renderizar Historial Anual
            if (history.length === 0) {
                historyContainer.innerHTML = `<p style="text-align:center; color:var(--text-muted); font-size:0.85rem; margin: 2rem 0;">No hay justificaciones registradas para esta sección en {{ $activePeriod->anio ?? $asignacion->seccion->anio_lectivo }}.</p>`;
            } else {
                let histHtml = `
                    <div class="table-container" style="overflow-x: auto; border: 1px solid var(--border-subtle); border-radius: 8px;">
                        <table class="custom-table">
                            <thead>
                                <tr>
                                    <th>Estudiante</th>
                                    <th>Fecha</th>
                                    <th>Sección</th>
                                    <th>Tipo</th>
                                    <th>Motivo</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                `;

                history.forEach(j => {
                    histHtml += `
                        <tr>
                            <td style="font-weight:600; color: var(--text-primary);">${j.nombre_completo}</td>
                            <td>${j.fecha.split('-').reverse().join('/')}</td>
                            <td><span class="badge" style="background-color: var(--status-a-bg); color: var(--status-a); font-weight: 700; border-radius: 6px; padding: 0.15rem 0.5rem; font-size:0.75rem;">{{ $nombre }}</span></td>
                            <td><span class="badge" style="background-color: var(--status-j-bg); color: var(--status-j); font-weight: 700; border-radius: 6px; padding: 0.15rem 0.5rem; font-size:0.75rem;">${justifTypeMap[j.tipo] || j.tipo}</span></td>
                            <td style="max-width: 220px; font-size: 0.82rem; color: var(--text-secondary); text-overflow: ellipsis; overflow: hidden; white-space: nowrap;">${j.motivo}</td>
                            <td>
                                <div style="display: flex; gap: 0.5rem;">
                                    <button type="button" class="btn-icon btn-history-edit" data-id="${j.id_estudiante}" data-name="${j.nombre_completo}" data-tipo="${j.tipo}" data-motivo="${j.motivo}" data-date="${j.fecha}" title="Editar" style="border: none; background: transparent; cursor: pointer; color: var(--text-secondary);">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                    </button>
                                    <button type="button" class="btn-icon btn-history-delete" data-id="${j.id_estudiante}" data-date="${j.fecha}" title="Eliminar" style="border: none; background: transparent; cursor: pointer; color: var(--status-a);">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    `;
                });

                histHtml += `
                            </tbody>
                        </table>
                    </div>
                `;
                historyContainer.innerHTML = histHtml;

                // Vincular eventos a los elementos del historial
                document.querySelectorAll('.btn-history-edit').forEach(b => {
                    b.addEventListener('click', function() {
                        const studentId = this.getAttribute('data-id');
                        const studentName = this.getAttribute('data-name');
                        const histDate = this.getAttribute('data-date');
                        
                        dateInput.value = histDate; // Sincroniza la fecha del filtro superior
                        modalStudentIdInput.value = studentId;
                        modalTitle.innerText = `Justificar Ausencia - ${studentName}`;
                        modalJustifType.value = this.getAttribute('data-tipo');
                        modalJustifReason.value = this.getAttribute('data-motivo');
                        
                        modalOverlay.classList.add('active');
                    });
                });

                document.querySelectorAll('.btn-history-delete').forEach(b => {
                    b.addEventListener('click', function() {
                        const studentId = this.getAttribute('data-id');
                        const histDate = this.getAttribute('data-date');
                        
                        Swal.fire({
                            title: '¿Eliminar Justificación?',
                            text: '¿Está seguro de eliminar esta justificación? El estudiante volverá a marcarse como Ausente.',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#EF4444',
                            cancelButtonColor: '#6B7280',
                            confirmButtonText: 'Sí, eliminar',
                            cancelButtonText: 'Cancelar'
                        }).then(async (result) => {
                            if (result.isConfirmed) {
                                try {
                                    const res = await fetch('/asistencia/injustificar', {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json',
                                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                        },
                                        body: JSON.stringify({
                                            id_asignacion: {{ $asignacion->id_asignacion }},
                                            id_estudiante: studentId,
                                            fecha: histDate
                                        })
                                    });

                                    if (!res.ok) throw new Error('Error al injustificar');
                                    
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Eliminado',
                                        text: 'Justificación eliminada con éxito.',
                                        timer: 1500,
                                        showConfirmButton: false
                                    });
                                    loadData();
                                } catch (e) {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: 'No se pudo procesar la solicitud.'
                                    });
                                }
                            }
                        });
                    });
                });
                                console.error(e);
                                alert('Error al procesar la solicitud.');
                            }
                        }
                    });
                });
            }

        } catch (error) {
            console.error('Error al cargar datos de justificaciones:', error);
            studentsContainer.innerHTML = `<p style="text-align:center; color:var(--status-a); font-weight:600;">Ocurrió un error al procesar los datos.</p>`;
            historyContainer.innerHTML = `<p style="text-align:center; color:var(--status-a); font-weight:600;">Ocurrió un error al procesar el historial.</p>`;
        }
    }

    dateInput.addEventListener('change', loadData);
    loadData();

    // 3. Modal y Formulario de Justificación
    btnCancel.addEventListener('click', function() {
        modalOverlay.classList.remove('active');
    });

    modalOverlay.addEventListener('click', function(e) {
        if (e.target === modalOverlay) {
            modalOverlay.classList.remove('active');
        }
    });

    modalForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const fecha = dateInput.value;
        const studentId = modalStudentIdInput.value;
        const tipo = modalJustifType.value;
        const motivo = modalJustifReason.value.trim();

        if (!fecha || !studentId || !tipo || !motivo) {
            alert('Por favor complete todos los campos.');
            return;
        }

        try {
            const res = await fetch('/asistencia/justificar', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    id_asignacion: {{ $asignacion->id_asignacion }},
                    id_estudiante: studentId,
                    fecha: fecha,
                    tipo: tipo,
                    motivo: motivo
                })
            });

            if (!res.ok) throw new Error('Error al justificar');
            const data = await res.json();
            
            if (data.success) {
                modalOverlay.classList.remove('active');
                loadData();
            } else {
                alert('No se pudo guardar la justificación.');
            }

        } catch (error) {
            console.error(error);
            alert('Ocurrió un error al guardar la justificación.');
        }
    });
});
</script>
@endsection
