@extends('layouts.app')

@section('title', 'Gestión de Años Lectivos - Control de Ausencias')
@section('page-title', 'Gestión de Años Lectivos')

@section('content')
<div class="glass-card">
    
    <!-- Fila de buscador y botones de acción -->
    <div style="display: flex; justify-content: space-between; align-items: center; gap: 1rem; margin-bottom: 1.5rem; flex-wrap: wrap;">
        
        <!-- Buscador -->
        <form method="GET" action="{{ route('periodos.index') }}" style="flex: 1; max-width: 400px; display: flex;">
            <div class="search-box" style="width: 100%; display: flex; align-items: center; background: white; border: 1px solid var(--border-subtle); padding: 0.5rem 0.75rem; border-radius: 8px; gap: 0.5rem;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: var(--text-muted);"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" name="search" placeholder="Buscar por año o nombre..." value="{{ request('search') }}" style="border: none; outline: none; width: 100%; color: var(--text-primary); font-size: 0.9rem;">
            </div>
        </form>

        <!-- Botones -->
        <div style="display: flex; gap: 0.75rem;">
            <button type="button" class="btn btn-primary" id="btnOpenAddModal" style="font-weight: 600; padding: 0.5rem 1.25rem; border-radius: 8px; cursor: pointer; border: none; background-color: var(--accent-primary); color: white;">Agregar Año Lectivo</button>
        </div>
    </div>

    <!-- Tabla de Años Lectivos -->
    <div class="table-container">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Año</th>
                    <th>Nombre del Período / Ciclo</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($periodos as $periodo)
                    <tr>
                        <td style="font-weight: 600; color: var(--accent-primary);">{{ $periodo->anio }}</td>
                        <td style="color: var(--text-secondary); font-weight: 500;">{{ $periodo->nombre_periodo }}</td>
                        <td>
                            @if($periodo->estado)
                                <span class="status-badge" style="background-color: var(--status-p-bg); color: var(--status-p); padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.8rem; font-weight: 700; display: inline-block;">Activo</span>
                            @else
                                <span class="status-badge" style="background-color: var(--status-a-bg); color: var(--text-muted); padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.8rem; font-weight: 700; display: inline-block;">Inactivo</span>
                            @endif
                        </td>
                        <td>
                            <div class="table-actions">
                                <!-- Editar -->
                                <button class="btn-icon btn-edit-periodo" title="Editar Período"
                                        data-id="{{ $periodo->id_periodo }}"
                                        data-anio="{{ $periodo->anio }}"
                                        data-nombre="{{ $periodo->nombre_periodo }}"
                                        data-estado="{{ $periodo->estado ? '1' : '0' }}">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                </button>

                                <!-- Activar / Desactivar -->
                                @if(!$periodo->estado)
                                    <button class="btn-icon btn-activate-periodo" title="Activar Período" style="color: var(--status-p);"
                                            data-id="{{ $periodo->id_periodo }}"
                                            data-nombre="{{ $periodo->nombre_periodo }}">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                                    </button>
                                @else
                                    <button class="btn-icon delete btn-deactivate-periodo" title="Desactivar Período" style="color: var(--status-a);"
                                            data-id="{{ $periodo->id_periodo }}"
                                            data-nombre="{{ $periodo->nombre_periodo }}">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 3rem; color: var(--text-muted); font-style: italic;">
                            No se encontraron años lectivos registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Agregar Período -->
<div class="modal-overlay" id="addPeriodoModal">
    <div class="modal-content" style="max-width: 450px;">
        <div class="modal-header">
            <h3 class="modal-title" style="color: var(--text-primary); font-family: var(--font-heading);">Agregar Año Lectivo</h3>
            <button class="btn-close-modal" id="btnCloseAddModalX">&times;</button>
        </div>
        <form action="{{ route('periodos.store') }}" method="POST">
            @csrf
            <div style="display: flex; flex-direction: column; gap: 1rem; padding: 1.5rem 0;">
                <div>
                    <label style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 0.4rem;">Año</label>
                    <input type="number" name="anio" class="modal-form-input" min="2000" max="2100" placeholder="Ej. 2026" required style="width: 100%; padding: 0.55rem 0.75rem; border: 1px solid var(--border-subtle); border-radius: 8px; outline: none; font-size: 0.9rem;">
                </div>
                
                <div>
                    <label style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 0.4rem;">Nombre del Período / Ciclo</label>
                    <input type="text" name="nombre_periodo" class="modal-form-input" placeholder="Ej. I Semestre 2026" required style="width: 100%; padding: 0.55rem 0.75rem; border: 1px solid var(--border-subtle); border-radius: 8px; outline: none; font-size: 0.9rem;">
                </div>

                <div style="display: flex; align-items: center; gap: 0.5rem; margin-top: 0.5rem;">
                    <input type="checkbox" name="estado" value="1" id="chkEstadoAdd" style="width: 16px; height: 16px; cursor: pointer;">
                    <label for="chkEstadoAdd" style="font-size: 0.85rem; color: var(--text-secondary); cursor: pointer; font-weight: 600;">Establecer como Período Activo</label>
                </div>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="btnCancelAddModal" style="border: 1px solid var(--border-subtle); background: white; color: var(--text-secondary); padding: 0.55rem 1.25rem; border-radius: 8px; font-weight: 600; cursor: pointer;">Cancelar</button>
                <button type="submit" class="btn btn-primary" style="background-color: var(--accent-primary); border: none; color: white; padding: 0.55rem 1.25rem; border-radius: 8px; font-weight: 600; cursor: pointer;">Guardar</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Editar Período -->
<div class="modal-overlay" id="editPeriodoModal">
    <div class="modal-content" style="max-width: 450px;">
        <div class="modal-header">
            <h3 class="modal-title" style="color: var(--text-primary); font-family: var(--font-heading);">Editar Año Lectivo</h3>
            <button class="btn-close-modal" id="btnCloseEditModalX">&times;</button>
        </div>
        <form action="" method="POST" id="editPeriodoForm">
            @csrf
            <div style="display: flex; flex-direction: column; gap: 1rem; padding: 1.5rem 0;">
                <div>
                    <label style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 0.4rem;">Año</label>
                    <input type="number" name="anio" id="edit_anio" class="modal-form-input" min="2000" max="2100" required style="width: 100%; padding: 0.55rem 0.75rem; border: 1px solid var(--border-subtle); border-radius: 8px; outline: none; font-size: 0.9rem;">
                </div>
                
                <div>
                    <label style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 0.4rem;">Nombre del Período / Ciclo</label>
                    <input type="text" name="nombre_periodo" id="edit_nombre_periodo" class="modal-form-input" required style="width: 100%; padding: 0.55rem 0.75rem; border: 1px solid var(--border-subtle); border-radius: 8px; outline: none; font-size: 0.9rem;">
                </div>

                <div style="display: flex; align-items: center; gap: 0.5rem; margin-top: 0.5rem;">
                    <input type="checkbox" name="estado" value="1" id="edit_estado" style="width: 16px; height: 16px; cursor: pointer;">
                    <label for="edit_estado" style="font-size: 0.85rem; color: var(--text-secondary); cursor: pointer; font-weight: 600;">Establecer como Período Activo</label>
                </div>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="btnCancelEditModal" style="border: 1px solid var(--border-subtle); background: white; color: var(--text-secondary); padding: 0.55rem 1.25rem; border-radius: 8px; font-weight: 600; cursor: pointer;">Cancelar</button>
                <button type="submit" class="btn btn-primary" style="background-color: var(--accent-primary); border: none; color: white; padding: 0.55rem 1.25rem; border-radius: 8px; font-weight: 600; cursor: pointer;">Guardar</button>
            </div>
        </form>
    </div>
</div>

<!-- Formulario Oculto para Acciones de Activar / Desactivar -->
<form method="POST" id="actionForm" style="display: none;">
    @csrf
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Referencias de Modales
    const addModal = document.getElementById('addPeriodoModal');
    const editModal = document.getElementById('editPeriodoModal');
    const actionForm = document.getElementById('actionForm');

    // Botones de Apertura/Cierre
    const btnOpenAddModal = document.getElementById('btnOpenAddModal');
    const btnCloseAddModalX = document.getElementById('btnCloseAddModalX');
    const btnCancelAddModal = document.getElementById('btnCancelAddModal');

    const btnCloseEditModalX = document.getElementById('btnCloseEditModalX');
    const btnCancelEditModal = document.getElementById('btnCancelEditModal');

    // Funciones de Apertura/Cierre
    function showModal(modal) {
        modal.style.display = 'flex';
    }

    function hideModal(modal) {
        modal.style.display = 'none';
    }

    // Modal Agregar Eventos
    btnOpenAddModal.addEventListener('click', () => showModal(addModal));
    btnCloseAddModalX.addEventListener('click', () => hideModal(addModal));
    btnCancelAddModal.addEventListener('click', () => hideModal(addModal));

    // Modal Editar Eventos
    btnCloseEditModalX.addEventListener('click', () => hideModal(editModal));
    btnCancelEditModal.addEventListener('click', () => hideModal(editModal));

    // Llenado de Modal Editar
    document.querySelectorAll('.btn-edit-periodo').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const anio = this.getAttribute('data-anio');
            const nombre = this.getAttribute('data-nombre');
            const estado = this.getAttribute('data-estado');

            document.getElementById('editPeriodoForm').action = `/periodos/update/${id}`;
            document.getElementById('edit_anio').value = anio;
            document.getElementById('edit_nombre_periodo').value = nombre;
            document.getElementById('edit_estado').checked = (estado === '1');

            showModal(editModal);
        });
    });

    // Confirmación para Activar Período
    document.querySelectorAll('.btn-activate-periodo').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const id = this.getAttribute('data-id');
            const nombre = this.getAttribute('data-nombre');
            
            Swal.fire({
                title: '¿Activar Ciclo Lectivo?',
                text: `Al activar "${nombre}", todos los demás períodos se desactivarán automáticamente en el sistema. ¿Deseas proceder?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#10B981',
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Sí, activar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    actionForm.action = `/periodos/activate/${id}`;
                    actionForm.submit();
                }
            });
        });
    });

    // Confirmación para Desactivar Período
    document.querySelectorAll('.btn-deactivate-periodo').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const id = this.getAttribute('data-id');
            const nombre = this.getAttribute('data-nombre');
            
            Swal.fire({
                title: '¿Desactivar Ciclo Lectivo?',
                text: `¿Estás seguro de que deseas desactivar el ciclo "${nombre}"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#EF4444',
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Sí, desactivar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    actionForm.action = `/periodos/deactivate/${id}`;
                    actionForm.submit();
                }
            });
        });
    });
});
</script>
@endsection
