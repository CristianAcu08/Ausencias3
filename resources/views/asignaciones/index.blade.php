@extends('layouts.app')

@section('title', 'Asignaciones Docentes - Control de Ausencias')
@section('page-title', 'Asignaciones Docentes')

@section('content')
<div class="glass-card">
    <div style="margin-bottom: 2rem;">
        <h3 style="margin-bottom: 0.5rem; color: var(--text-primary); font-family: var(--font-heading); font-size: 1.5rem;">Panel de Asignaciones (Año Lectivo {{ $activePeriod->anio ?? date('Y') }})</h3>
        <p style="color: var(--text-secondary); font-size: 0.9rem;">Asigna o desasigna materias para cada sección correspondiente a cada docente haciendo clic sobre la sección.</p>
    </div>

    @if($profesores->isEmpty())
        <div style="text-align: center; padding: 4rem 2rem; background: var(--bg-primary); border-radius: var(--border-radius-lg); border: 1px solid var(--border-subtle);">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color: var(--text-muted); margin-bottom: 1rem;"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            <p style="color: var(--text-primary); font-weight: 600; font-size: 1.1rem; margin-bottom: 0.25rem;">No hay profesores registrados</p>
            <p style="color: var(--text-muted); font-size: 0.85rem;">Registra usuarios con el rol de "Profesor" para poder realizar asignaciones.</p>
        </div>
    @else
        <div class="assignments-container">
            @foreach($profesores as $profesor)
                <div class="glass-card teacher-assignment-card" style="margin-bottom: 0; display: flex; flex-direction: column;">
                    <div class="assignment-card-header">
                        <h3 style="font-size: 1.15rem; color: var(--text-primary); font-family: var(--font-heading); font-weight: 700; margin-bottom: 0.15rem;">{{ $profesor->nombre ?? $profesor->nombre_usuario }}</h3>
                        <p style="color: var(--text-muted); font-size: 0.8rem; margin: 0;">Usuario: {{ $profesor->nombre_usuario }} | Cédula: {{ $profesor->cedula }}</p>
                    </div>

                    <div style="margin-top: 1rem; flex: 1;">
                        <h4 style="font-size: 0.75rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.75rem;">Secciones y Materias:</h4>
                        
                        <div class="assignment-sections-list">
                            @foreach($secciones as $seccion)
                                @php
                                    // Obtener todas las materias asignadas a este profesor en esta sección
                                    $materiasAsignadas = $asignaciones->filter(function ($val) use ($profesor, $seccion) {
                                        return $val->id_usuario == $profesor->id_usuario && $val->id_seccion == $seccion->id_seccion;
                                    });
                                    $isAssigned = $materiasAsignadas->isNotEmpty();
                                    
                                    // Crear un string con los nombres de las materias
                                    $descMaterias = '';
                                    if ($isAssigned) {
                                        $descMaterias = $materiasAsignadas->map(function($a) {
                                            return ($a->materia->codigo ?? '') . ' - ' . ($a->materia->nombre ?? 'Materia');
                                        })->join(', ');
                                    }
                                @endphp
                                <div class="assignment-section-pill btn-open-assign-modal {{ $isAssigned ? 'assigned' : '' }}" 
                                     style="cursor: pointer; display: inline-flex; align-items: center; gap: 0.25rem;"
                                     data-user="{{ $profesor->id_usuario }}" 
                                     data-username="{{ $profesor->nombre ?? $profesor->nombre_usuario }}"
                                     data-section="{{ $seccion->id_seccion }}" 
                                     data-sectionname="{{ $seccion->nombre_seccion }}"
                                     title="{{ $isAssigned ? 'Materias: ' . $descMaterias : 'Haga clic para asignar materias' }}">
                                    {{ $seccion->nombre_seccion }}
                                    @if($materiasAsignadas->count() > 0)
                                        <span style="font-size: 0.75rem; font-weight: bold; background: rgba(255,255,255,0.3); border-radius: 99px; padding: 0.05rem 0.35rem; display: inline-block;">
                                            {{ $materiasAsignadas->count() }}
                                        </span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<!-- Modal para Asignar Materias -->
<div class="modal-overlay" id="assignMateriaModal">
    <div class="modal-content" style="max-width: 500px;">
        <div class="modal-header">
            <h3 class="modal-title" style="color: var(--text-primary); font-family: var(--font-heading);" id="assignModalTitle">Asignar Materias</h3>
            <button class="btn-close-modal" id="btnAssignCloseX">&times;</button>
        </div>
        
        <div style="padding: 0.5rem 0; font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 1rem;" id="assignModalSubtitle">
            Selecciona las materias correspondientes para esta sección.
        </div>

        <div style="display: flex; gap: 0.5rem; margin-bottom: 1rem;">
            <button type="button" class="btn btn-secondary" id="btnSelectAllMaterias" style="padding: 0.35rem 0.75rem; font-size: 0.8rem; border-radius: 6px; border: 1px solid var(--border-subtle); background: white; color: var(--text-secondary); cursor: pointer;">Seleccionar Todas</button>
            <button type="button" class="btn btn-secondary" id="btnClearAllMaterias" style="padding: 0.35rem 0.75rem; font-size: 0.8rem; border-radius: 6px; border: 1px solid var(--border-subtle); background: white; color: var(--text-secondary); cursor: pointer;">Desmarcar Todas</button>
        </div>

        <form id="assignMateriaForm">
            <input type="hidden" name="id_usuario" id="assign_id_usuario">
            <input type="hidden" name="id_seccion" id="assign_id_seccion">

            <div style="max-height: 250px; overflow-y: auto; border: 1px solid var(--border-subtle); border-radius: 8px; padding: 0.75rem; display: flex; flex-direction: column; gap: 0.6rem; background: white;" id="materiasCheckboxList">
                <!-- Se poblará vía AJAX -->
                <div style="text-align: center; color: var(--text-muted); font-style: italic; padding: 1rem;">Cargando materias...</div>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="btnAssignCancel" style="border: 1px solid var(--border-subtle); background: white; color: var(--text-secondary); padding: 0.5rem 1.25rem; border-radius: 8px; font-weight: 600; cursor: pointer;">Cancelar</button>
                <button type="submit" class="btn btn-primary" style="background-color: var(--accent-primary); border: none; color: white; padding: 0.5rem 1.25rem; border-radius: 8px; font-weight: 600; cursor: pointer;">Guardar Asignación</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('assignMateriaModal');
    const closeBtnX = document.getElementById('btnAssignCloseX');
    const cancelBtn = document.getElementById('btnAssignCancel');
    const selectAllBtn = document.getElementById('btnSelectAllMaterias');
    const clearAllBtn = document.getElementById('btnClearAllMaterias');
    const form = document.getElementById('assignMateriaForm');
    const checkboxList = document.getElementById('materiasCheckboxList');
    
    const inputUsuario = document.getElementById('assign_id_usuario');
    const inputSeccion = document.getElementById('assign_id_seccion');
    const modalTitle = document.getElementById('assignModalTitle');
    const modalSubtitle = document.getElementById('assignModalSubtitle');

    function openModal(userId, userName, sectionId, sectionName) {
        inputUsuario.value = userId;
        inputSeccion.value = sectionId;
        modalTitle.innerText = `Asignar Materias: ${sectionName}`;
        modalSubtitle.innerHTML = `Profesor(a): <strong>${userName}</strong> en Sección <strong>${sectionName}</strong>`;

        checkboxList.innerHTML = `<div style="text-align: center; color: var(--text-muted); font-style: italic; padding: 1rem;">Cargando materias...</div>`;
        modal.style.display = 'flex';

        // Cargar materias vía AJAX
        fetch(`/asignaciones/get-materias/${userId}/${sectionId}`)
            .then(response => response.json())
            .then(materias => {
                if (materias.length === 0) {
                    checkboxList.innerHTML = `<div style="text-align: center; color: var(--status-a); font-weight: 600; padding: 1rem;">No hay materias activas registradas en el sistema.</div>`;
                    return;
                }

                checkboxList.innerHTML = materias.map(materia => {
                    return `
                        <label style="display: flex; align-items: center; gap: 0.6rem; cursor: pointer; padding: 0.35rem 0.5rem; border-radius: 6px; hover:background-color: var(--bg-primary);">
                            <input type="checkbox" name="materias[]" value="${materia.id_materia}" class="materia-checkbox" ${materia.assigned ? 'checked' : ''} style="width: 17px; height: 17px; cursor: pointer;">
                            <div style="display: flex; flex-direction: column;">
                                <span style="font-weight: 600; font-size: 0.9rem; color: var(--text-primary);">${materia.nombre}</span>
                                <span style="font-size: 0.75rem; color: var(--text-muted);">${materia.codigo} | ${materia.area_academica ?? 'Área General'}</span>
                            </div>
                        </label>
                    `;
                }).join('');
            })
            .catch(error => {
                console.error('Error al cargar materias:', error);
                checkboxList.innerHTML = `<div style="text-align: center; color: var(--status-a); font-weight: 600; padding: 1rem;">Error de red al cargar materias.</div>`;
            });
    }

    function hideModal() {
        modal.style.display = 'none';
    }

    // Registrar clicks en los pills de secciones
    document.querySelectorAll('.btn-open-assign-modal').forEach(pill => {
        pill.addEventListener('click', function() {
            const userId = this.getAttribute('data-user');
            const userName = this.getAttribute('data-username');
            const sectionId = this.getAttribute('data-section');
            const sectionName = this.getAttribute('data-sectionname');
            openModal(userId, userName, sectionId, sectionName);
        });
    });

    closeBtnX.addEventListener('click', hideModal);
    cancelBtn.addEventListener('click', hideModal);
    
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            hideModal();
        }
    });

    // Botones de selección masiva en el modal
    selectAllBtn.addEventListener('click', function() {
        document.querySelectorAll('.materia-checkbox').forEach(cb => cb.checked = true);
    });

    clearAllBtn.addEventListener('click', function() {
        document.querySelectorAll('.materia-checkbox').forEach(cb => cb.checked = false);
    });

    // Enviar formulario por AJAX
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const userId = inputUsuario.value;
        const sectionId = inputSeccion.value;
        
        // Obtener IDs de materias seleccionadas
        const selectedMaterias = [];
        document.querySelectorAll('.materia-checkbox:checked').forEach(cb => {
            selectedMaterias.push(cb.value);
        });

        // Deshabilitar botón de guardar
        const submitBtn = form.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerText = 'Guardando...';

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
            submitBtn.disabled = false;
            submitBtn.innerText = 'Guardar Asignación';
            if (data.success) {
                hideModal();
                alert('Asignación de materias guardada con éxito.');
                window.location.reload(); // Recargar la página para refrescar los contadores y colores de los pills
            } else {
                alert('Error al guardar: ' + (data.error || 'Ocurrió un problema.'));
            }
        })
        .catch(error => {
            submitBtn.disabled = false;
            submitBtn.innerText = 'Guardar Asignación';
            console.error('Error al guardar asignaciones:', error);
            alert('Error de red al conectar con el servidor.');
        });
    });
});
</script>
@endsection
