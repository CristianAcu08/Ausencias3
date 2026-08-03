@extends('layouts.app')

@section('title', 'Asignaciones Docentes - Control de Ausencias')
@section('page-title', 'Asignaciones Docentes')

@section('content')
<div class="glass-card">
    <div style="margin-bottom: 2rem;">
        <h3 style="margin-bottom: 0.5rem; color: var(--text-primary); font-family: var(--font-heading); font-size: 1.5rem;">Panel de Asignaciones (Año Lectivo {{ $activePeriod->anio ?? date('Y') }})</h3>
        <p style="color: var(--text-secondary); font-size: 0.9rem;">Asigna o desasigna las secciones correspondientes a cada docente haciendo clic en las casillas correspondientes.</p>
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
                        <h3 style="font-size: 1.15rem; color: var(--text-primary); font-family: var(--font-heading); font-weight: 700; margin-bottom: 0.15rem;">{{ $profesor->nombre_usuario }}</h3>
                        <p style="color: var(--text-muted); font-size: 0.8rem; margin: 0;">Cédula: {{ $profesor->cedula }}</p>
                    </div>

                    <div style="margin-top: 1rem; flex: 1;">
                        <h4 style="font-size: 0.75rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.75rem;">Secciones Asignadas:</h4>
                        
                        <div class="assignment-sections-list">
                            @foreach($secciones as $seccion)
                                @php
                                    // Comprobar si esta sección está asignada a este profesor
                                    $isAssigned = $asignaciones->contains(function ($val) use ($profesor, $seccion) {
                                        return $val->id_usuario == $profesor->id_usuario && $val->id_seccion == $seccion->id_seccion;
                                    });
                                @endphp
                                <label class="assignment-section-checkbox">
                                    <input type="checkbox" class="assign-toggle" 
                                           data-user="{{ $profesor->id_usuario }}" 
                                           data-section="{{ $seccion->id_seccion }}" 
                                           {{ $isAssigned ? 'checked' : '' }}
                                           style="width: 16px; height: 16px; cursor: pointer; border-radius: 4px; border: 1.5px solid var(--border-subtle);">
                                    <span class="assignment-section-pill {{ $isAssigned ? 'assigned' : '' }}">
                                        {{ $seccion->nombre_seccion }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<!-- Lógica AJAX para cambios automáticos -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('.assign-toggle');
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const userId = this.getAttribute('data-user');
            const sectionId = this.getAttribute('data-section');
            const assigned = this.checked;
            
            // Alternar clase CSS de forma inmediata
            const pill = this.nextElementSibling;
            if (assigned) {
                pill.classList.add('assigned');
            } else {
                pill.classList.remove('assigned');
            }

            // Realizar post por fetch
            fetch('{{ route("asignaciones.toggle") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    id_usuario: userId,
                    id_seccion: sectionId,
                    assigned: assigned ? 1 : 0
                })
            })
            .then(response => response.json())
            .then(data => {
                if (!data.success) {
                    alert('Error al guardar la asignación: ' + (data.error || 'Intenta de nuevo'));
                    // Revertir UI en caso de error
                    this.checked = !assigned;
                    if (assigned) {
                        pill.classList.remove('assigned');
                    } else {
                        pill.classList.add('assigned');
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Ocurrió un error al conectar con el servidor.');
                // Revertir UI
                this.checked = !assigned;
                if (assigned) {
                    pill.classList.remove('assigned');
                } else {
                    pill.classList.add('assigned');
                }
            });
        });
    });
});
</script>
@endsection
