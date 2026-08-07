@extends('layouts.app')

@section('title', 'Registro de Profesores - Control de Ausencias')
@section('page-title', 'Registro de Profesores')

@section('content')
<!-- CDN de SheetJS para procesar Excel en el cliente -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<div class="glass-card">
    
    <!-- Fila de buscador y botones de acción -->
    <div style="display: flex; justify-content: space-between; align-items: center; gap: 1rem; margin-bottom: 1.5rem; flex-wrap: wrap;">
        
        <!-- Buscador -->
        <form method="GET" action="{{ route('profesores.index') }}" style="flex: 1; max-width: 400px; display: flex;">
            <div class="search-box" style="width: 100%; display: flex; align-items: center; background: white; border: 1px solid var(--border-subtle); padding: 0.5rem 0.75rem; border-radius: 8px; gap: 0.5rem;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: var(--text-muted);"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" name="search" placeholder="Buscar por nombre o ID..." value="{{ request('search') }}" style="border: none; outline: none; width: 100%; color: var(--text-primary); font-size: 0.9rem;">
            </div>
        </form>

        <!-- Botones -->
        <div style="display: flex; gap: 0.75rem;">
            <button type="button" class="btn btn-secondary" id="btnDownloadTemplate" style="font-weight: 600; padding: 0.5rem 1.25rem; border-radius: 8px; cursor: pointer; border: 1px solid var(--border-subtle); background: white; color: var(--text-secondary);">Plantilla Excel</button>
            <button type="button" class="btn btn-primary" id="btnOpenAddTeacherModal" style="font-weight: 600; padding: 0.5rem 1.25rem; border-radius: 8px; cursor: pointer; border: none; background-color: var(--accent-primary); color: white;">Agregar Profesor</button>
        </div>
    </div>

    <!-- Selector de archivos oculto -->
    <input type="file" id="excelFileInput" accept=".xlsx, .xls" style="display: none;">

    <!-- Zona de arrastre de Excel (Drag & Drop) -->
    <div class="drag-drop-zone" id="excelDropZone" style="position: relative;">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: var(--text-muted); margin-bottom: 0.5rem; display: inline-block;">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
            <polyline points="17 8 12 3 7 8"/>
            <line x1="12" y1="3" x2="12" y2="15"/>
        </svg>
        <p id="uploadZoneText" style="font-weight: 500; font-size: 0.95rem; color: var(--text-primary); margin: 0 0 0.25rem 0;">Arrastra tu archivo Excel aquí o haz clic para subir profesores</p>
        <span id="uploadZoneSubtext" style="font-size: 0.8rem; color: var(--text-muted); display: block;">Formatos admitidos: .xlsx, .xls (Columnas: ID, Nombre, Apellidos, Email, Telefono)</span>
    </div>

    <!-- Tabla de Profesores -->
    <div class="table-container">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Identificación</th>
                    <th>Nombre Completo</th>
                    <th>Correo Electrónico</th>
                    <th>Teléfono</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($profesores as $profesor)
                    <tr>
                        <td style="font-weight: 600; color: var(--text-primary);">{{ $profesor->cedula }}</td>
                        <td style="font-weight: 500;">{{ $profesor->nombre_usuario }}</td>
                        <td style="color: var(--text-secondary);">{{ $profesor->correo }}</td>
                        <td>{{ $profesor->telefono ?? 'N/D' }}</td>
                        <td>
                            <div class="table-actions">
                                <button class="btn-icon btn-edit-teacher" title="Editar Profesor"
                                        data-id="{{ $profesor->id_usuario }}"
                                        data-cedula="{{ $profesor->cedula }}"
                                        data-nombre="{{ $profesor->nombre_usuario }}"
                                        data-correo="{{ $profesor->correo }}"
                                        data-telefono="{{ $profesor->telefono }}"
                                        data-estado="{{ $profesor->estado }}">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                </button>
                                <button class="btn-icon delete btn-deactivate-teacher" title="Desactivar Profesor"
                                        data-id="{{ $profesor->id_usuario }}"
                                        data-name="{{ $profesor->nombre_usuario }}">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 3rem; color: var(--text-muted); font-style: italic;">
                            No se encontraron profesores registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Estructura del Modal "Agregar Profesor" -->
<div class="modal-overlay" id="addTeacherModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title" style="color: var(--text-primary); font-family: var(--font-heading);">Agregar Profesor</h3>
            <button class="btn-close-modal" id="btnCloseModalX">&times;</button>
        </div>
        <form action="{{ route('profesores.store') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div>
                    <label style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 0.4rem;">Identificación / Cédula</label>
                    <input type="text" name="cedula" class="modal-form-input" placeholder="Ej. PROF-202" required oninput="this.value = this.value.replace(/[^0-9\-]/g, '')">
                </div>
                
                <div>
                    <label style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 0.4rem;">Nombre Completo</label>
                    <input type="text" name="nombre_usuario" class="modal-form-input" placeholder="Ej. Carlos Mora Alfaro" required>
                </div>

                <div class="form-grid two-cols">
                    <div>
                        <label style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 0.4rem;">Correo Electrónico</label>
                        <input type="email" name="correo" class="modal-form-input" placeholder="Ej. carlos.mora@escuela.cr" required>
                    </div>
                    <div>
                        <label style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 0.4rem;">Teléfono</label>
                        <input type="text" name="telefono" class="modal-form-input" placeholder="Ej. 8888-8888" oninput="this.value = this.value.replace(/[^0-9\-]/g, '')">
                    </div>
                </div>

                <div style="display: flex; align-items: center; gap: 0.5rem; margin-top: 0.5rem;">
                    <input type="checkbox" name="estado" value="1" checked id="chkEstado" style="width: 16px; height: 16px; cursor: pointer;">
                    <label for="chkEstado" style="font-size: 0.85rem; color: var(--text-secondary); cursor: pointer; font-weight: 600;">Profesor Activo</label>
                </div>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="btnCancelModal" style="border: 1px solid var(--border-subtle); background: white; color: var(--text-secondary); padding: 0.5rem 1.25rem; border-radius: 8px; font-weight: 600; cursor: pointer;">Cancelar</button>
                <button type="submit" class="btn btn-primary" style="background-color: var(--accent-primary); border: none; color: white; padding: 0.5rem 1.25rem; border-radius: 8px; font-weight: 600; cursor: pointer;">Guardar</button>
            </div>
        </form>
    </div>
</div>

<!-- Estructura del Modal "Editar Profesor" -->
<div class="modal-overlay" id="editTeacherModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title" style="color: var(--text-primary); font-family: var(--font-heading);">Editar Profesor</h3>
            <button class="btn-close-modal" id="btnEditCloseModalX">&times;</button>
        </div>
        <form action="" method="POST" id="editTeacherForm">
            @csrf
            <div class="form-grid">
                <div>
                    <label style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 0.4rem;">Identificación / Cédula</label>
                    <input type="text" name="cedula" id="edit_cedula" class="modal-form-input" required oninput="this.value = this.value.replace(/[^0-9\-]/g, '')">
                </div>
                
                <div>
                    <label style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 0.4rem;">Nombre Completo</label>
                    <input type="text" name="nombre_usuario" id="edit_nombre_usuario" class="modal-form-input" required>
                </div>

                <div class="form-grid two-cols">
                    <div>
                        <label style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 0.4rem;">Correo Electrónico</label>
                        <input type="email" name="correo" id="edit_correo" class="modal-form-input" required>
                    </div>
                    <div>
                        <label style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 0.4rem;">Teléfono</label>
                        <input type="text" name="telefono" id="edit_telefono" class="modal-form-input" oninput="this.value = this.value.replace(/[^0-9\-]/g, '')">
                    </div>
                </div>

                <div style="display: flex; align-items: center; gap: 0.5rem; margin-top: 0.5rem;">
                    <input type="checkbox" name="estado" value="1" id="edit_chkEstado" style="width: 16px; height: 16px; cursor: pointer;">
                    <label for="edit_chkEstado" style="font-size: 0.85rem; color: var(--text-secondary); cursor: pointer; font-weight: 600;">Profesor Activo</label>
                </div>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="btnEditCancelModal" style="border: 1px solid var(--border-subtle); background: white; color: var(--text-secondary); padding: 0.5rem 1.25rem; border-radius: 8px; font-weight: 600; cursor: pointer;">Cancelar</button>
                <button type="submit" class="btn btn-primary" style="background-color: var(--accent-primary); border: none; color: white; padding: 0.5rem 1.25rem; border-radius: 8px; font-weight: 600; cursor: pointer;">Guardar Cambios</button>
            </div>
        </form>
    </div>
</div>

<!-- Formulario Oculto de Desactivación -->
<form id="deactivateTeacherForm" method="POST" style="display: none;">
    @csrf
</form>

<!-- Lógica de Importación de Excel, Plantilla y Modales -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const btnDownload = document.getElementById('btnDownloadTemplate');
    const fileInput = document.getElementById('excelFileInput');
    const dropZone = document.getElementById('excelDropZone');
    const textMain = document.getElementById('uploadZoneText');
    const textSub = document.getElementById('uploadZoneSubtext');

    // Elementos del Modal Agregar
    const btnOpenModal = document.getElementById('btnOpenAddTeacherModal');
    const modal = document.getElementById('addTeacherModal');
    const btnCloseModalX = document.getElementById('btnCloseModalX');
    const btnCancelModal = document.getElementById('btnCancelModal');

    // Elementos del Modal Editar
    const editModal = document.getElementById('editTeacherModal');
    const btnEditCloseModalX = document.getElementById('btnEditCloseModalX');
    const btnEditCancelModal = document.getElementById('btnEditCancelModal');
    const editForm = document.getElementById('editTeacherForm');
    
    const editCedula = document.getElementById('edit_cedula');
    const editNombreUsuario = document.getElementById('edit_nombre_usuario');
    const editCorreo = document.getElementById('edit_correo');
    const editTelefono = document.getElementById('edit_telefono');
    const editChkEstado = document.getElementById('edit_chkEstado');

    // Formulario de Desactivación
    const deactivateForm = document.getElementById('deactivateTeacherForm');

    // 1. Abrir Modal Agregar
    btnOpenModal.addEventListener('click', function() {
        modal.style.display = 'flex';
    });

    // 2. Cerrar Modal Agregar
    function hideModal() {
        modal.style.display = 'none';
    }

    btnCloseModalX.addEventListener('click', hideModal);
    btnCancelModal.addEventListener('click', hideModal);

    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            hideModal();
        }
    });

    // 2.1 Abrir Modal Editar cargando datos
    document.querySelectorAll('.btn-edit-teacher').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const cedula = this.getAttribute('data-cedula');
            const nombre = this.getAttribute('data-nombre');
            const correo = this.getAttribute('data-correo');
            const telefono = this.getAttribute('data-telefono');
            const estado = this.getAttribute('data-estado');

            // Cargar datos
            editCedula.value = cedula;
            editNombreUsuario.value = nombre;
            editCorreo.value = correo;
            editTelefono.value = telefono || '';
            
            // Estado (checkbox)
            editChkEstado.checked = parseInt(estado) === 1;

            // Cambiar action del formulario dinámicamente
            editForm.action = `/profesores/update/${id}`;

            // Mostrar modal
            editModal.style.display = 'flex';
        });
    });

    // Cerrar Modal Editar
    function hideEditModal() {
        editModal.style.display = 'none';
    }

    btnEditCloseModalX.addEventListener('click', hideEditModal);
    btnEditCancelModal.addEventListener('click', hideEditModal);

    editModal.addEventListener('click', function(e) {
        if (e.target === editModal) {
            hideEditModal();
        }
    });

    // 2.2 Acción Desactivar Profesor
    document.querySelectorAll('.btn-deactivate-teacher').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const id = this.getAttribute('data-id');
            const name = this.getAttribute('data-name');
            
            Swal.fire({
                title: '¿Desactivar Profesor?',
                text: `¿Estás seguro de que deseas desactivar al profesor ${name}?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#EF4444',
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Sí, desactivar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    deactivateForm.action = `/profesores/deactivate/${id}`;
                    deactivateForm.submit();
                }
            });
        });
    });

    // 3. Descarga de Plantilla Excel Real
    btnDownload.addEventListener('click', function() {
        const wb = XLSX.utils.book_new();
        
        // Cabeceras según la captura: ID, Nombre, Apellidos, Email, Telefono
        const data = [
            ["ID", "Nombre", "Apellidos", "Email", "Telefono"],
            ["PROF-202", "Carlos", "Mora Alfaro", "carlos.mora@escuela.cr", "8888-8888"],
            ["PROF-303", "Ana", "Rojas Castro", "ana.rojas@escuela.cr", "8777-7777"],
            ["PROF-404", "Juan", "Pérez Gómez", "juan.perez@escuela.cr", "8666-6666"]
        ];
        
        const ws = XLSX.utils.aoa_to_sheet(data);
        XLSX.utils.book_append_sheet(wb, ws, "Profesores");
        XLSX.writeFile(wb, "plantilla_profesores.xlsx");
    });

    // 4. Click en la zona abre el explorador
    dropZone.addEventListener('click', function() {
        fileInput.click();
    });

    // 5. Arrastrar y Soltar (Drag & Drop)
    dropZone.addEventListener('dragover', function(e) {
        e.preventDefault();
        dropZone.classList.add('dragover');
    });

    dropZone.addEventListener('dragleave', function() {
        dropZone.classList.remove('dragover');
    });

    dropZone.addEventListener('drop', function(e) {
        e.preventDefault();
        dropZone.classList.remove('dragover');
        if (e.dataTransfer.files.length) {
            processFile(e.dataTransfer.files[0]);
        }
    });

    fileInput.addEventListener('change', function(e) {
        if (e.target.files.length) {
            processFile(e.target.files[0]);
        }
    });

    function processFile(file) {
        const fileType = file.name.split('.').pop().toLowerCase();
        if (fileType !== 'xlsx' && fileType !== 'xls') {
            alert('Formato de archivo inválido. Por favor sube un archivo Excel (.xlsx o .xls)');
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            try {
                const data = new Uint8Array(e.target.result);
                const workbook = XLSX.read(data, { type: 'array' });
                
                const sheetName = workbook.SheetNames[0];
                const worksheet = workbook.Sheets[sheetName];
                const rawRows = XLSX.utils.sheet_to_json(worksheet, { header: 1 });
                
                if (rawRows.length <= 1) {
                    alert('El archivo Excel está vacío o no tiene la cabecera correspondiente.');
                    return;
                }

                const headers = rawRows[0].map(h => String(h).trim().toLowerCase());
                
                const idIdx = headers.indexOf('id');
                const nameIdx = headers.indexOf('nombre');
                const lastNameIdx = headers.indexOf('apellidos');
                const emailIdx = headers.indexOf('email');
                const telIdx = headers.indexOf('telefono');

                if (idIdx === -1 || nameIdx === -1 || lastNameIdx === -1 || emailIdx === -1) {
                    alert('El archivo Excel debe contener exactamente las siguientes cabeceras: ID, Nombre, Apellidos, Email, Telefono');
                    return;
                }

                const profesores = [];
                for (let i = 1; i < rawRows.length; i++) {
                    const row = rawRows[i];
                    if (row.length === 0 || !row[idIdx]) continue;

                    // Unir Nombre + Apellidos para el nombre_usuario del sistema
                    const fullName = (String(row[nameIdx]).trim() + ' ' + String(row[lastNameIdx]).trim()).trim();

                    profesores.push({
                        cedula: String(row[idIdx]).trim(),
                        nombre: fullName,
                        correo: String(row[emailIdx]).trim(),
                        telefono: telIdx !== -1 && row[telIdx] ? String(row[telIdx]).trim() : null
                    });
                }

                if (profesores.length === 0) {
                    alert('No se encontraron profesores válidos para registrar.');
                    return;
                }

                submitImport(profesores);

            } catch (err) {
                console.error(err);
                alert('Ocurrió un error al procesar el archivo Excel.');
            }
        };
        reader.readAsArrayBuffer(file);
    }

    function submitImport(profesores) {
        dropZone.style.pointerEvents = 'none';
        textMain.innerText = 'Importando profesores en el servidor...';
        textSub.innerText = 'Por favor espera un momento.';

        fetch('{{ route("profesores.import") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ profesores: profesores })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('¡Éxito! Se registraron correctamente ' + data.count + ' profesores.');
                window.location.reload();
            } else {
                alert('Error al importar: ' + (data.error || 'Ocurrió un inconveniente.'));
                resetDropZone();
            }
        })
        .catch(err => {
            console.error(err);
            alert('Error de red al conectar con el servidor.');
            resetDropZone();
        });
    }

    function resetDropZone() {
        dropZone.style.pointerEvents = 'auto';
        textMain.innerText = 'Arrastra tu archivo Excel aquí o haz clic para subir profesores';
        textSub.innerText = 'Formatos admitidos: .xlsx, .xls (Columnas: ID, Nombre, Apellidos, Email, Telefono)';
    }
});
</script>
@endsection
