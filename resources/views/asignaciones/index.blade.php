@extends('layouts.app')

@section('title', 'Asignaciones Docentes - Control de Ausencias')
@section('page-title', 'Asignaciones Docentes')

@section('content')
@php
    $getAreaColor = function($area) {
        $area = mb_strtolower($area);
        if (str_contains($area, 'exactas') || str_contains($area, 'matem') || str_contains($area, 'cálculo')) {
            return ['bg' => 'rgba(16, 185, 129, 0.1)', 'text' => '#10B981', 'border' => 'rgba(16, 185, 129, 0.2)']; // Emerald
        }
        if (str_contains($area, 'cien') || str_contains($area, 'biolo') || str_contains($area, 'fisi') || str_contains($area, 'quimi')) {
            return ['bg' => 'rgba(6, 182, 212, 0.1)', 'text' => '#06B6D4', 'border' => 'rgba(6, 182, 212, 0.2)']; // Cyan
        }
        if (str_contains($area, 'letras') || str_contains($area, 'idioma') || str_contains($area, 'ingl') || str_contains($area, 'espa') || str_contains($area, 'fran')) {
            return ['bg' => 'rgba(139, 92, 246, 0.1)', 'text' => '#8B5CF6', 'border' => 'rgba(139, 92, 246, 0.2)']; // Purple
        }
        if (str_contains($area, 'social') || str_contains($area, 'cívica') || str_contains($area, 'historia') || str_contains($area, 'geogra')) {
            return ['bg' => 'rgba(245, 158, 11, 0.1)', 'text' => '#D97706', 'border' => 'rgba(245, 158, 11, 0.2)']; // Amber
        }
        return ['bg' => 'rgba(74, 133, 223, 0.1)', 'text' => '#4A85DF', 'border' => 'rgba(74, 133, 223, 0.2)']; // Blue/Accent
    };

    $groupedAsignaciones = $asignaciones->groupBy(function($item) {
        return $item->id_usuario . '-' . $item->id_seccion;
    });
@endphp

<!-- Panel Superior de Estadísticas -->
<div style="display: flex; gap: 1rem; margin-bottom: 2rem; flex-wrap: wrap;">
    <div class="glass-card" style="flex: 1; min-width: 220px; padding: 1.25rem; display: flex; align-items: center; gap: 1rem; margin-bottom: 0;">
        <div style="width: 48px; height: 48px; border-radius: 12px; background: rgba(74, 133, 223, 0.1); color: var(--accent-primary); display: flex; align-items: center; justify-content: center;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <div>
            <span style="font-size: 0.8rem; color: var(--text-muted); font-weight: 600; display: block; text-transform: uppercase;">Docentes con Cargas</span>
            <span style="font-size: 1.5rem; font-weight: 800; color: var(--text-primary);">{{ $groupedAsignaciones->pluck('0.id_usuario')->unique()->count() }}</span>
        </div>
    </div>
    <div class="glass-card" style="flex: 1; min-width: 220px; padding: 1.25rem; display: flex; align-items: center; gap: 1rem; margin-bottom: 0;">
        <div style="width: 48px; height: 48px; border-radius: 12px; background: rgba(16, 185, 129, 0.1); color: #10B981; display: flex; align-items: center; justify-content: center;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
        </div>
        <div>
            <span style="font-size: 0.8rem; color: var(--text-muted); font-weight: 600; display: block; text-transform: uppercase;">Secciones Asignadas</span>
            <span style="font-size: 1.5rem; font-weight: 800; color: var(--text-primary);">{{ $groupedAsignaciones->pluck('0.id_seccion')->unique()->count() }}</span>
        </div>
    </div>
    <div class="glass-card" style="flex: 1; min-width: 220px; padding: 1.25rem; display: flex; align-items: center; gap: 1rem; margin-bottom: 0;">
        <div style="width: 48px; height: 48px; border-radius: 12px; background: rgba(139, 92, 246, 0.1); color: #8B5CF6; display: flex; align-items: center; justify-content: center;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1" ry="1"/></svg>
        </div>
        <div>
            <span style="font-size: 0.8rem; color: var(--text-muted); font-weight: 600; display: block; text-transform: uppercase;">Cargas Académicas</span>
            <span style="font-size: 1.5rem; font-weight: 800; color: var(--text-primary);">{{ $asignaciones->count() }}</span>
        </div>
    </div>
</div>

<!-- Panel Principal -->
<div class="glass-card">
    <div style="display: flex; justify-content: space-between; align-items: center; gap: 1.5rem; margin-bottom: 1.5rem; flex-wrap: wrap;">
        <!-- Buscador Real-Time -->
        <div class="search-box" style="flex: 1; max-width: 400px; display: flex; align-items: center; background: white; border: 1px solid var(--border-subtle); padding: 0.6rem 0.8rem; border-radius: 8px; gap: 0.5rem;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: var(--text-muted);"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="text" id="assignSearchInput" placeholder="Buscar por docente, sección o materia..." style="border: none; outline: none; width: 100%; color: var(--text-primary); font-size: 0.9rem;">
        </div>

        <!-- Botón de Acción Principal -->
        <button type="button" class="btn btn-primary" id="btnOpenNewAssignModal" style="font-weight: 600; padding: 0.6rem 1.5rem; border-radius: 8px; cursor: pointer; border: none; background-color: var(--accent-primary); color: white; display: inline-flex; align-items: center; gap: 0.5rem;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Nueva Asignación
        </button>
    </div>

    <!-- Tabla de Asignaciones -->
    <div class="table-container">
        <table class="custom-table" id="assignmentsTable">
            <thead>
                <tr>
                    <th style="width: 30%;">Docente / Profesor</th>
                    <th style="width: 15%;">Sección</th>
                    <th style="width: 45%;">Materias Impartidas</th>
                    <th style="width: 10%; text-align: center;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($groupedAsignaciones as $key => $grupo)
                    @php
                        $primerReg = $grupo->first();
                        $nombreDocente = $primerReg->docente->nombre ?? $primerReg->docente->nombre_usuario;
                        $usernameDocente = $primerReg->docente->nombre_usuario;
                        $cedulaDocente = $primerReg->docente->cedula;
                        
                        $nombreSeccion = $primerReg->seccion->nombre_seccion;
                        
                        // Parse nivel descriptivo
                        $partes = explode('-', $nombreSeccion);
                        $numNivel = $partes[0] ?? '';
                        $numGrupo = $partes[1] ?? '';
                        $nivelesDesc = [
                            '7' => 'Sétimo', '8' => 'Octavo', '9' => 'Noveno',
                            '10' => 'Décimo', '11' => 'Undécimo', '12' => 'Duodécimo'
                        ];
                        $gruposMap = [
                            '1' => 'Uno', '2' => 'Dos', '3' => 'Tres', '4' => 'Cuatro', '5' => 'Cinco', '6' => 'Seis'
                        ];
                        $descSeccion = isset($nivelesDesc[$numNivel]) ? ($nivelesDesc[$numNivel] . ' ' . ($gruposMap[$numGrupo] ?? $numGrupo)) : ($primerReg->seccion->nivel . ' ' . $numGrupo);
                    @endphp
                    <tr class="assignment-row">
                        <td>
                            <div style="display: flex; flex-direction: column; gap: 0.15rem;">
                                <span class="row-docente-name" style="font-weight: 700; color: var(--text-primary); font-size: 0.95rem;">{{ $nombreDocente }}</span>
                                <span style="font-size: 0.78rem; color: var(--text-muted);">Usuario: {{ $usernameDocente }} | Cédula: {{ $cedulaDocente }}</span>
                            </div>
                        </td>
                        <td>
                            <div style="display: flex; flex-direction: column; gap: 0.15rem;">
                                <span class="row-seccion-code" style="font-weight: 700; color: var(--accent-primary); font-size: 1.1rem; font-family: var(--font-heading);">{{ $nombreSeccion }}</span>
                                <span style="font-size: 0.78rem; color: var(--text-muted);">{{ $descSeccion }}</span>
                            </div>
                        </td>
                        <td>
                            <div class="row-materias-container" style="display: flex; flex-wrap: wrap; gap: 0.4rem; padding: 0.2rem 0;">
                                @foreach($grupo as $asig)
                                    @php 
                                        $colors = $getAreaColor($asig->materia->area_academica ?? '');
                                    @endphp
                                    <span class="materia-badge" 
                                          style="display: inline-flex; align-items: center; background-color: {{ $colors['bg'] }}; color: {{ $colors['text'] }}; border: 1px solid {{ $colors['border'] }}; padding: 0.25rem 0.6rem; border-radius: 6px; font-size: 0.8rem; font-weight: 600;"
                                          title="Área: {{ $asig->materia->area_academica }}">
                                        {{ $asig->materia->nombre }}
                                        <span style="font-size: 0.7rem; opacity: 0.65; margin-left: 0.25rem;">({{ $asig->materia->codigo }})</span>
                                    </span>
                                @endforeach
                            </div>
                        </td>
                        <td>
                            <div class="table-actions" style="justify-content: center; gap: 0.75rem;">
                                <button class="btn-icon btn-edit-assignment" title="Editar Materias"
                                        data-user="{{ $primerReg->id_usuario }}"
                                        data-username="{{ $nombreDocente }}"
                                        data-section="{{ $primerReg->id_seccion }}"
                                        data-sectionname="{{ $nombreSeccion }}"
                                        style="background: var(--bg-primary); border-radius: 8px; padding: 0.45rem;">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="var(--text-primary)" stroke-width="2.5"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                </button>
                                <button class="btn-icon delete btn-delete-assignment" title="Eliminar Todas las Cargas"
                                        data-user="{{ $primerReg->id_usuario }}"
                                        data-username="{{ $nombreDocente }}"
                                        data-section="{{ $primerReg->id_seccion }}"
                                        data-sectionname="{{ $nombreSeccion }}"
                                        style="background: rgba(244, 63, 94, 0.08); border-radius: 8px; padding: 0.45rem;">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="var(--status-a)" stroke-width="2.5"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 4rem 2rem; color: var(--text-muted); font-style: italic;">
                            <div style="display: flex; flex-direction: column; align-items: center; gap: 0.5rem;">
                                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1" ry="1"/></svg>
                                <span>No hay asignaciones académicas registradas en este periodo.</span>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal para Crear/Editar Asignaciones -->
<div class="modal-overlay" id="assignModal">
    <div class="modal-content" style="max-width: 520px; border-radius: var(--border-radius-lg);">
        <div class="modal-header" style="border-bottom: 1px solid var(--border-subtle); padding-bottom: 1rem;">
            <h3 class="modal-title" style="color: var(--text-primary); font-family: var(--font-heading); font-size: 1.3rem; font-weight: 700;" id="assignModalTitle">Asignar Materias</h3>
            <button class="btn-close-modal" id="btnAssignCloseX" style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: var(--text-muted);">&times;</button>
        </div>
        
        <form id="assignMateriaForm" style="margin-top: 1rem;">
            @csrf
            <div style="display: flex; flex-direction: column; gap: 1.25rem;">
                
                <!-- Dropdown Selección Docente -->
                <div id="wrapperSelectDocente">
                    <label style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 0.4rem;">Docente / Profesor</label>
                    <select name="id_usuario" id="assign_id_usuario" class="modal-form-select" required style="width: 100%; padding: 0.6rem 0.8rem; border: 1px solid var(--border-subtle); border-radius: 6px; outline: none; background: white; cursor: pointer;">
                        <option value="" disabled selected>Seleccione un profesor...</option>
                        @foreach($profesores as $profesor)
                            <option value="{{ $profesor->id_usuario }}">{{ $profesor->nombre ?? $profesor->nombre_usuario }} ({{ $profesor->cedula }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Campo Fijo Docente (Para Modo Edición) -->
                <div id="wrapperFijoDocente" style="display: none;">
                    <label style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 0.2rem;">Docente / Profesor</label>
                    <div id="fijoDocenteText" style="font-weight: 700; color: var(--text-primary); font-size: 1rem; background: var(--bg-primary); padding: 0.6rem 0.8rem; border-radius: 6px;"></div>
                </div>

                <!-- Dropdown Selección Sección -->
                <div id="wrapperSelectSeccion">
                    <label style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 0.4rem;">Sección</label>
                    <select name="id_seccion" id="assign_id_seccion" class="modal-form-select" required style="width: 100%; padding: 0.6rem 0.8rem; border: 1px solid var(--border-subtle); border-radius: 6px; outline: none; background: white; cursor: pointer;">
                        <option value="" disabled selected>Seleccione una sección...</option>
                        @foreach($secciones as $seccion)
                            <option value="{{ $seccion->id_seccion }}">Sección {{ $seccion->nombre_seccion }} (Grado {{ $seccion->nivel }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Campo Fijo Sección (Para Modo Edición) -->
                <div id="wrapperFijoSeccion" style="display: none;">
                    <label style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 0.2rem;">Sección</label>
                    <div id="fijoSeccionText" style="font-weight: 700; color: var(--text-primary); font-size: 1rem; background: var(--bg-primary); padding: 0.6rem 0.8rem; border-radius: 6px;"></div>
                </div>

                <!-- Checkbox List de Materias -->
                <div>
                    <label style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 0.4rem;">Materias a Impartir</label>
                    
                    <div style="display: flex; gap: 0.5rem; margin-bottom: 0.75rem;">
                        <button type="button" class="btn btn-secondary" id="btnSelectAllMaterias" style="padding: 0.3rem 0.6rem; font-size: 0.75rem; border-radius: 6px; border: 1px solid var(--border-subtle); background: white; color: var(--text-secondary); cursor: pointer; font-weight: 600;">Seleccionar Todas</button>
                        <button type="button" class="btn btn-secondary" id="btnClearAllMaterias" style="padding: 0.3rem 0.6rem; font-size: 0.75rem; border-radius: 6px; border: 1px solid var(--border-subtle); background: white; color: var(--text-secondary); cursor: pointer; font-weight: 600;">Desmarcar Todas</button>
                    </div>

                    <div style="max-height: 200px; overflow-y: auto; border: 1px solid var(--border-subtle); border-radius: 8px; padding: 0.75rem; display: flex; flex-direction: column; gap: 0.6rem; background: white;" id="materiasCheckboxList">
                        @foreach($materias as $materia)
                            <label style="display: flex; align-items: center; gap: 0.6rem; cursor: pointer; padding: 0.35rem 0.5rem; border-radius: 6px;" class="materia-item-row">
                                <input type="checkbox" name="materias[]" value="{{ $materia->id_materia }}" class="materia-checkbox" style="width: 17px; height: 17px; cursor: pointer;">
                                <div style="display: flex; flex-direction: column;">
                                    <span style="font-weight: 600; font-size: 0.88rem; color: var(--text-primary);">{{ $materia->nombre }}</span>
                                    <span style="font-size: 0.75rem; color: var(--text-muted);">{{ $materia->codigo }} | {{ $materia->area_academica }}</span>
                                </div>
                            </label>
                        @endforeach
                        @if($materias->isEmpty())
                            <div style="text-align: center; color: var(--status-a); font-weight: 600; padding: 1rem; font-size: 0.85rem;">No hay materias activas registradas en el sistema.</div>
                        @endif
                    </div>
                </div>
            </div>
            
            <div class="modal-footer" style="border-top: 1px solid var(--border-subtle); padding-top: 1rem; margin-top: 1.5rem; display: flex; justify-content: flex-end; gap: 0.75rem;">
                <button type="button" class="btn btn-secondary" id="btnAssignCancel" style="border: 1px solid var(--border-subtle); background: white; color: var(--text-secondary); padding: 0.55rem 1.25rem; border-radius: 8px; font-weight: 600; cursor: pointer;">Cancelar</button>
                <button type="submit" class="btn btn-primary" id="btnSubmitAssign" style="background-color: var(--accent-primary); border: none; color: white; padding: 0.55rem 1.5rem; border-radius: 8px; font-weight: 600; cursor: pointer;">Guardar Asignación</button>
            </div>
        </form>
    </div>
</div>

<!-- Formulario Oculto de Eliminación Completa -->
<form id="deleteAssignmentForm" method="POST" style="display: none;">
    @csrf
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Referencias DOM
    const modal = document.getElementById('assignModal');
    const closeBtnX = document.getElementById('btnAssignCloseX');
    const cancelBtn = document.getElementById('btnAssignCancel');
    const selectAllBtn = document.getElementById('btnSelectAllMaterias');
    const clearAllBtn = document.getElementById('btnClearAllMaterias');
    const form = document.getElementById('assignMateriaForm');
    const searchInput = document.getElementById('assignSearchInput');
    
    // Selects del Modal
    const selectDocente = document.getElementById('assign_id_usuario');
    const selectSeccion = document.getElementById('assign_id_seccion');
    
    // Contenedores Modal
    const wrapperSelectDocente = document.getElementById('wrapperSelectDocente');
    const wrapperFijoDocente = document.getElementById('wrapperFijoDocente');
    const fijoDocenteText = document.getElementById('fijoDocenteText');

    const wrapperSelectSeccion = document.getElementById('wrapperSelectSeccion');
    const wrapperFijoSeccion = document.getElementById('wrapperFijoSeccion');
    const fijoSeccionText = document.getElementById('fijoSeccionText');
    
    const modalTitle = document.getElementById('assignModalTitle');
    const btnSubmit = document.getElementById('btnSubmitAssign');

    // 1. Buscador Real-Time de Asignaciones
    searchInput.addEventListener('input', function() {
        const query = this.value.toLowerCase().trim();
        const rows = document.querySelectorAll('#assignmentsTable tbody .assignment-row');
        
        rows.forEach(row => {
            const docente = row.querySelector('.row-docente-name').innerText.toLowerCase();
            const seccion = row.querySelector('.row-seccion-code').innerText.toLowerCase();
            const materias = Array.from(row.querySelectorAll('.materia-badge')).map(badge => badge.innerText.toLowerCase()).join(' ');

            if (docente.includes(query) || seccion.includes(query) || materias.includes(query)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });

    // 2. Abrir Modal en Modo: Nueva Asignación
    document.getElementById('btnOpenNewAssignModal').addEventListener('click', function() {
        modalTitle.innerText = "Nueva Asignación Docente";
        form.reset();
        
        // Mostrar selectores y ocultar textos fijos
        wrapperSelectDocente.style.display = 'block';
        selectDocente.required = true;
        wrapperFijoDocente.style.display = 'none';
        
        wrapperSelectSeccion.style.display = 'block';
        selectSeccion.required = true;
        wrapperFijoSeccion.style.display = 'none';

        // Desmarcar todos los checkboxes
        document.querySelectorAll('.materia-checkbox').forEach(cb => cb.checked = false);

        modal.style.display = 'flex';
    });

    // 3. Abrir Modal en Modo: Editar Asignación
    document.querySelectorAll('.btn-edit-assignment').forEach(btn => {
        btn.addEventListener('click', function() {
            const userId = this.getAttribute('data-user');
            const userName = this.getAttribute('data-username');
            const sectionId = this.getAttribute('data-section');
            const sectionName = this.getAttribute('data-sectionname');

            modalTitle.innerText = "Editar Materias de Asignación";
            form.reset();

            // Ocultar selectores y mostrar textos fijos (no se puede editar la llave docente-sección, sólo sus materias)
            wrapperSelectDocente.style.display = 'none';
            selectDocente.required = false;
            selectDocente.value = userId; 
            wrapperFijoDocente.style.display = 'block';
            fijoDocenteText.innerText = userName;

            wrapperSelectSeccion.style.display = 'none';
            selectSeccion.required = false;
            selectSeccion.value = sectionId;
            wrapperFijoSeccion.style.display = 'block';
            fijoSeccionText.innerText = `Sección ${sectionName}`;

            // Desmarcar checkboxes inicialmente
            document.querySelectorAll('.materia-checkbox').forEach(cb => cb.checked = false);

            // Cargar materias asignadas activas vía AJAX
            fetch(`/asignaciones/get-materias/${userId}/${sectionId}`)
                .then(response => response.json())
                .then(materias => {
                    materias.forEach(materia => {
                        if (materia.assigned) {
                            const cb = document.querySelector(`.materia-checkbox[value="${materia.id_materia}"]`);
                            if (cb) cb.checked = true;
                        }
                    });
                })
                .catch(error => {
                    console.error('Error al cargar materias:', error);
                });

            modal.style.display = 'flex';
        });
    });

    // 4. Cerrar Modal
    function hideModal() {
        modal.style.display = 'none';
    }

    closeBtnX.addEventListener('click', hideModal);
    cancelBtn.addEventListener('click', hideModal);
    modal.addEventListener('click', function(e) {
        if (e.target === modal) hideModal();
    });

    // 5. Controles Selección Masiva
    selectAllBtn.addEventListener('click', function() {
        document.querySelectorAll('.materia-checkbox').forEach(cb => cb.checked = true);
    });

    clearAllBtn.addEventListener('click', function() {
        document.querySelectorAll('.materia-checkbox').forEach(cb => cb.checked = false);
    });

    // 6. Enviar Formulario de Asignación (Crear / Editar)
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        const userId = selectDocente.value;
        const sectionId = selectSeccion.value;

        const selectedMaterias = [];
        document.querySelectorAll('.materia-checkbox:checked').forEach(cb => {
            selectedMaterias.push(cb.value);
        });

        // Deshabilitar botón
        btnSubmit.disabled = true;
        btnSubmit.innerText = 'Guardando...';

        fetch('{{ route("asignaciones.save_materias") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                id_usuario: userId,
                id_seccion: sectionId,
                materias: selectedMaterias
            })
        })
        .then(response => response.json())
        .then(data => {
            btnSubmit.disabled = false;
            btnSubmit.innerText = 'Guardar Asignación';
            if (data.success) {
                hideModal();
                alert('Asignación guardada correctamente.');
                window.location.reload();
            } else {
                alert('Error al guardar: ' + (data.error || 'Ocurrió un problema.'));
            }
        })
        .catch(error => {
            btnSubmit.disabled = false;
            btnSubmit.innerText = 'Guardar Asignación';
            console.error('Error de red:', error);
            alert('Error de red al conectar con el servidor.');
        });
    });

    // 7. Eliminar toda la carga (desasignar todas las materias)
    document.querySelectorAll('.btn-delete-assignment').forEach(btn => {
        btn.addEventListener('click', function() {
            const userId = this.getAttribute('data-user');
            const userName = this.getAttribute('data-username');
            const sectionId = this.getAttribute('data-section');
            const sectionName = this.getAttribute('data-sectionname');

            Swal.fire({
                title: '¿Eliminar Carga Académica?',
                text: `¿Estás seguro de que deseas eliminar todas las materias asignadas al docente ${userName} en la sección ${sectionName}?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#EF4444',
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Sí, eliminar todo',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Para eliminar, enviamos un arreglo vacío de materias a save_materias
                    fetch('{{ route("asignaciones.save_materias") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            id_usuario: userId,
                            id_seccion: sectionId,
                            materias: []
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: '¡Eliminado!',
                                text: 'Cargas académicas eliminadas con éxito.',
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Error al eliminar: ' + (data.error || 'Ocurrió un problema.')
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error al eliminar:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error de red al conectar con el servidor.'
                        });
                    });
                }
            });
        });
    });
});
</script>
@endsection
