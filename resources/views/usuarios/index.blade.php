@extends('layouts.app')

@section('title', 'Control de Usuarios - Control de Ausencias')
@section('page-title', 'Control de Usuarios del Sistema')

@section('content')
<div class="glass-card">
    
    <!-- Fila de buscador y botones de acción -->
    <div style="display: flex; justify-content: space-between; align-items: center; gap: 1rem; margin-bottom: 1.5rem; flex-wrap: wrap;">
        
        <!-- Buscador -->
        <form method="GET" action="{{ route('usuarios.index') }}" style="flex: 1; max-width: 400px; display: flex;">
            <div class="search-box" style="width: 100%; display: flex; align-items: center; background: white; border: 1px solid var(--border-subtle); padding: 0.5rem 0.75rem; border-radius: 8px; gap: 0.5rem;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: var(--text-muted);"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" name="search" placeholder="Buscar usuario por login o nombre..." value="{{ request('search') }}" style="border: none; outline: none; width: 100%; color: var(--text-primary); font-size: 0.9rem;">
            </div>
        </form>

        <!-- Botón Agregar Usuario -->
        <div>
            <button type="button" class="btn btn-primary" id="btnOpenAddUserModal" style="font-weight: 600; padding: 0.5rem 1.25rem; border-radius: 8px; cursor: pointer; border: none; background-color: var(--accent-primary); color: white;">Agregar Usuario</button>
        </div>
    </div>

    <!-- Alertas de éxito o error -->
    @if(session('success'))
        <div style="background-color: var(--status-p-bg); color: var(--status-p); border: 1px solid var(--status-p); border-radius: var(--border-radius-sm); padding: 0.75rem; font-size: 0.875rem; margin-bottom: 1.5rem; font-weight: 600;">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div style="background-color: var(--status-a-bg); color: var(--status-a); border: 1px solid var(--status-a); border-radius: var(--border-radius-sm); padding: 0.75rem; font-size: 0.875rem; margin-bottom: 1.5rem; font-weight: 600;">
            {{ session('error') }}
        </div>
    @endif

    <!-- Tabla de Usuarios -->
    <div class="table-container">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Nombre de Usuario</th>
                    <th>Nombre Completo</th>
                    <th>Rol</th>
                    <th>Asociación</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($usuarios as $usuario)
                    @php
                        // Asociación
                        if ($usuario->id_rol == 1) {
                            $asociacion = '-';
                            $badgeClass = 'admin';
                            $roleLabel = 'Admin(Director)';
                        } elseif ($usuario->id_rol == 2) {
                            $asociacion = 'Prof: ' . $usuario->nombre;
                            $badgeClass = 'prof';
                            $roleLabel = 'Profesor';
                        } elseif ($usuario->id_rol == 3) {
                            $asociacion = 'Orientación';
                            $badgeClass = 'guia';
                            $roleLabel = 'Orientacion';
                        } else {
                            $asociacion = '-';
                            $badgeClass = 'inactive';
                            $roleLabel = $usuario->rol->nombre_rol ?? 'Usuario';
                        }
                    @endphp
                    <tr>
                        <td style="font-weight: 600; color: var(--text-primary);">{{ $usuario->nombre_usuario }}</td>
                        <td style="font-weight: 500;">{{ $usuario->nombre ?? 'N/D' }}</td>
                        <td>
                            <span class="badge {{ $badgeClass }}">{{ $roleLabel }}</span>
                        </td>
                        <td style="font-size: 0.85rem; color: var(--text-secondary);">{{ $asociacion }}</td>
                        <td>
                            @if($usuario->estado)
                                <span class="badge active">Activo</span>
                            @else
                                <span class="badge inactive">Inactivo</span>
                            @endif
                        </td>
                        <td>
                            <div class="table-actions">
                                <button class="btn-icon btn-edit-user" title="Editar Usuario"
                                        data-id="{{ $usuario->id_usuario }}"
                                        data-cedula="{{ $usuario->cedula }}"
                                        data-username="{{ $usuario->nombre_usuario }}"
                                        data-nombre="{{ $usuario->nombre }}"
                                        data-correo="{{ $usuario->correo }}"
                                        data-telefono="{{ $usuario->telefono }}"
                                        data-id_rol="{{ $usuario->id_rol }}"
                                        data-estado="{{ $usuario->estado }}">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                </button>
                                @if(Auth::user()->id_usuario != $usuario->id_usuario)
                                    <button class="btn-icon delete btn-deactivate-user" title="Eliminar Usuario"
                                            data-id="{{ $usuario->id_usuario }}"
                                            data-username="{{ $usuario->nombre_usuario }}">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 3rem; color: var(--text-muted); font-style: italic;">
                            No se encontraron usuarios registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal "Agregar Usuario" -->
<div class="modal-overlay" id="addUserModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); align-items: center; justify-content: center; z-index: 1000;">
    <div class="modal-content" style="background: white; padding: 2rem; border-radius: 12px; width: 100%; max-width: 500px; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
        <div class="modal-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h3 class="modal-title" style="color: var(--text-primary); font-family: var(--font-heading); margin: 0; font-size: 1.25rem;">Agregar Usuario</h3>
            <button class="btn-close-modal" id="btnCloseModalX" style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: var(--text-muted);">&times;</button>
        </div>
        <form action="{{ route('usuarios.store') }}" method="POST">
            @csrf
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <div>
                    <label style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 0.4rem;">Cédula / Identificación</label>
                    <input type="text" name="cedula" class="modal-form-input" placeholder="Ej. 1-1111-1111" required style="width: 100%; padding: 0.6rem 0.8rem; border: 1px solid var(--border-subtle); border-radius: 6px; outline: none;" oninput="this.value = this.value.replace(/[^0-9\-]/g, '')">
                </div>
                
                <div>
                    <label style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 0.4rem;">Nombre de Usuario / Login</label>
                    <input type="text" name="nombre_usuario" class="modal-form-input" placeholder="Ej. carlosm" required style="width: 100%; padding: 0.6rem 0.8rem; border: 1px solid var(--border-subtle); border-radius: 6px; outline: none;">
                </div>

                <div>
                    <label style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 0.4rem;">Nombre Completo</label>
                    <input type="text" name="nombre" class="modal-form-input" placeholder="Ej. Carlos Mora Alfaro" required style="width: 100%; padding: 0.6rem 0.8rem; border: 1px solid var(--border-subtle); border-radius: 6px; outline: none;">
                </div>

                <div>
                    <label style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 0.4rem;">Correo Electrónico</label>
                    <input type="email" name="correo" class="modal-form-input" placeholder="Ej. carlos.mora@escuela.cr" required style="width: 100%; padding: 0.6rem 0.8rem; border: 1px solid var(--border-subtle); border-radius: 6px; outline: none;">
                </div>

                <div style="display: flex; gap: 1rem;">
                    <div style="flex: 1;">
                        <label style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 0.4rem;">Teléfono</label>
                        <input type="text" name="telefono" class="modal-form-input" placeholder="Ej. 8888-8888" style="width: 100%; padding: 0.6rem 0.8rem; border: 1px solid var(--border-subtle); border-radius: 6px; outline: none;" oninput="this.value = this.value.replace(/[^0-9\-]/g, '')">
                    </div>
                    <div style="flex: 1;">
                        <label style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 0.4rem;">Rol</label>
                        <select name="id_role_display" id="select_role" style="width: 100%; padding: 0.6rem 0.8rem; border: 1px solid var(--border-subtle); border-radius: 6px; outline: none; background: white; cursor: pointer;">
                            <option value="1">Admin(Director)</option>
                            <option value="2">Profesor</option>
                            <option value="3">Orientacion</option>
                        </select>
                        <input type="hidden" name="id_rol" id="hidden_role" value="1">
                    </div>
                </div>

                <div>
                    <label style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 0.4rem;">Contraseña</label>
                    <div class="input-password-container">
                        <input type="password" name="contrasena" class="modal-form-input" placeholder="••••••••" required style="width: 100%; padding: 0.6rem 2.5rem 0.6rem 0.8rem; border: 1px solid var(--border-subtle); border-radius: 6px; outline: none;">
                        <button type="button" class="btn-toggle-password" tabindex="-1" aria-label="Mostrar/Ocultar contraseña" style="right: 0.8rem;">
                            <svg class="eye-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                            <svg class="eye-icon-off" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                                <line x1="1" y1="1" x2="23" y2="23"></line>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="modal-footer" style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 1.5rem;">
                <button type="button" class="btn btn-secondary" id="btnCancelModal" style="border: 1px solid var(--border-subtle); background: white; color: var(--text-secondary); padding: 0.5rem 1.25rem; border-radius: 8px; font-weight: 600; cursor: pointer;">Cancelar</button>
                <button type="submit" class="btn btn-primary" style="background-color: var(--accent-primary); border: none; color: white; padding: 0.5rem 1.25rem; border-radius: 8px; font-weight: 600; cursor: pointer;">Guardar</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal "Editar Usuario" -->
<div class="modal-overlay" id="editUserModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); align-items: center; justify-content: center; z-index: 1000;">
    <div class="modal-content" style="background: white; padding: 2rem; border-radius: 12px; width: 100%; max-width: 500px; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
        <div class="modal-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h3 class="modal-title" style="color: var(--text-primary); font-family: var(--font-heading); margin: 0; font-size: 1.25rem;">Editar Usuario</h3>
            <button class="btn-close-modal" id="btnEditCloseModalX" style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: var(--text-muted);">&times;</button>
        </div>
        <form action="" method="POST" id="editUserForm">
            @csrf
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <div>
                    <label style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 0.4rem;">Cédula / Identificación</label>
                    <input type="text" name="cedula" id="edit_cedula" class="modal-form-input" required style="width: 100%; padding: 0.6rem 0.8rem; border: 1px solid var(--border-subtle); border-radius: 6px; outline: none;" oninput="this.value = this.value.replace(/[^0-9\-]/g, '')">
                </div>
                
                <div>
                    <label style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 0.4rem;">Nombre de Usuario / Login</label>
                    <input type="text" name="nombre_usuario" id="edit_username" class="modal-form-input" required style="width: 100%; padding: 0.6rem 0.8rem; border: 1px solid var(--border-subtle); border-radius: 6px; outline: none;">
                </div>

                <div>
                    <label style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 0.4rem;">Nombre Completo</label>
                    <input type="text" name="nombre" id="edit_nombre" class="modal-form-input" required style="width: 100%; padding: 0.6rem 0.8rem; border: 1px solid var(--border-subtle); border-radius: 6px; outline: none;">
                </div>

                <div>
                    <label style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 0.4rem;">Correo Electrónico</label>
                    <input type="email" name="correo" id="edit_correo" class="modal-form-input" required style="width: 100%; padding: 0.6rem 0.8rem; border: 1px solid var(--border-subtle); border-radius: 6px; outline: none;">
                </div>

                <div style="display: flex; gap: 1rem;">
                    <div style="flex: 1;">
                        <label style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 0.4rem;">Teléfono</label>
                        <input type="text" name="telefono" id="edit_telefono" class="modal-form-input" style="width: 100%; padding: 0.6rem 0.8rem; border: 1px solid var(--border-subtle); border-radius: 6px; outline: none;" oninput="this.value = this.value.replace(/[^0-9\-]/g, '')">
                    </div>
                    <div style="flex: 1;">
                        <label style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 0.4rem;">Rol</label>
                        <select name="id_role_display" id="edit_select_role" style="width: 100%; padding: 0.6rem 0.8rem; border: 1px solid var(--border-subtle); border-radius: 6px; outline: none; background: white; cursor: pointer;">
                            <option value="1">Admin(Director)</option>
                            <option value="2">Profesor</option>
                            <option value="3">Orientacion</option>
                        </select>
                        <input type="hidden" name="id_rol" id="edit_hidden_role" value="1">
                    </div>
                </div>

                <div>
                    <label style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 0.4rem;">Contraseña</label>
                    <div class="input-password-container">
                        <input type="password" name="contrasena" class="modal-form-input" placeholder="••••••••" style="width: 100%; padding: 0.6rem 2.5rem 0.6rem 0.8rem; border: 1px solid var(--border-subtle); border-radius: 6px; outline: none;">
                        <button type="button" class="btn-toggle-password" tabindex="-1" aria-label="Mostrar/Ocultar contraseña" style="right: 0.8rem;">
                            <svg class="eye-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                            <svg class="eye-icon-off" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                                <line x1="1" y1="1" x2="23" y2="23"></line>
                            </svg>
                        </button>
                    </div>
                    <span style="font-size: 0.75rem; color: var(--text-muted); display: block; margin-top: 0.2rem;">Dejar en blanco para mantener la contraseña actual.</span>
                </div>

                <div style="display: flex; align-items: center; gap: 0.5rem; margin-top: 0.5rem;">
                    <input type="checkbox" name="estado" value="1" id="edit_chkEstado" style="width: 16px; height: 16px; cursor: pointer;">
                    <label for="edit_chkEstado" style="font-size: 0.85rem; color: var(--text-secondary); cursor: pointer; font-weight: 600;">Usuario Activo</label>
                </div>
            </div>
            
            <div class="modal-footer" style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 1.5rem;">
                <button type="button" class="btn btn-secondary" id="btnEditCancelModal" style="border: 1px solid var(--border-subtle); background: white; color: var(--text-secondary); padding: 0.5rem 1.25rem; border-radius: 8px; font-weight: 600; cursor: pointer;">Cancelar</button>
                <button type="submit" class="btn btn-primary" style="background-color: var(--accent-primary); border: none; color: white; padding: 0.5rem 1.25rem; border-radius: 8px; font-weight: 600; cursor: pointer;">Guardar Cambios</button>
            </div>
        </form>
    </div>
</div>

<!-- Formulario Oculto de Desactivación -->
<form id="deactivateUserForm" method="POST" style="display: none;">
    @csrf
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Modal Agregar
    const btnOpenAdd = document.getElementById('btnOpenAddUserModal');
    const addModal = document.getElementById('addUserModal');
    const btnCloseAddX = document.getElementById('btnCloseModalX');
    const btnCancelAdd = document.getElementById('btnCancelModal');
    const selectRole = document.getElementById('select_role');
    const hiddenRole = document.getElementById('hidden_role');

    // Mapear role a id_rol real
    selectRole.addEventListener('change', function() {
        hiddenRole.value = this.value;
    });

    btnOpenAdd.addEventListener('click', function() {
        addModal.style.display = 'flex';
    });

    function hideAddModal() {
        addModal.style.display = 'none';
    }
    btnCloseAddX.addEventListener('click', hideAddModal);
    btnCancelAdd.addEventListener('click', hideAddModal);

    addModal.addEventListener('click', function(e) {
        if (e.target === addModal) hideAddModal();
    });

    // Modal Editar
    const editModal = document.getElementById('editUserModal');
    const btnCloseEditX = document.getElementById('btnEditCloseModalX');
    const btnCancelEdit = document.getElementById('btnEditCancelModal');
    const editForm = document.getElementById('editUserForm');

    const editCedula = document.getElementById('edit_cedula');
    const editUsername = document.getElementById('edit_username');
    const editNombre = document.getElementById('edit_nombre');
    const editCorreo = document.getElementById('edit_correo');
    const editTelefono = document.getElementById('edit_telefono');
    const editSelectRole = document.getElementById('edit_select_role');
    const editHiddenRole = document.getElementById('edit_hidden_role');

    editSelectRole.addEventListener('change', function() {
        editHiddenRole.value = this.value;
    });

    const editChkEstado = document.getElementById('edit_chkEstado');

    document.querySelectorAll('.btn-edit-user').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const cedula = this.getAttribute('data-cedula');
            const username = this.getAttribute('data-username');
            const nombre = this.getAttribute('data-nombre');
            const correo = this.getAttribute('data-correo');
            const telefono = this.getAttribute('data-telefono');
            const id_rol = this.getAttribute('data-id_rol');
            const estado = this.getAttribute('data-estado');

            // Llenar formulario
            editCedula.value = cedula;
            editUsername.value = username;
            editNombre.value = nombre;
            editCorreo.value = correo;
            editTelefono.value = telefono || '';
            editSelectRole.value = id_rol;
            editHiddenRole.value = id_rol;
            editChkEstado.checked = parseInt(estado) === 1;

            // Form Action
            editForm.action = `/usuarios/update/${id}`;

            editModal.style.display = 'flex';
        });
    });

    function hideEditModal() {
        editModal.style.display = 'none';
    }
    btnCloseEditX.addEventListener('click', hideEditModal);
    btnCancelEdit.addEventListener('click', hideEditModal);

    editModal.addEventListener('click', function(e) {
        if (e.target === editModal) hideEditModal();
    });

    // Desactivar Usuario
    const deactivateForm = document.getElementById('deactivateUserForm');
    document.querySelectorAll('.btn-deactivate-user').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const id = this.getAttribute('data-id');
            const username = this.getAttribute('data-username');
            
            Swal.fire({
                title: '¿Desactivar Usuario?',
                text: `¿Estás seguro de que deseas desactivar al usuario "${username}"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#EF4444',
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Sí, desactivar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    deactivateForm.action = `/usuarios/deactivate/${id}`;
                    deactivateForm.submit();
                }
            });
        });
    });
});
</script>
@endsection
