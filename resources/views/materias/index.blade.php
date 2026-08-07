@extends('layouts.app')

@section('title', 'Gestión de Materias - Control de Ausencias')
@section('page-title', 'Gestión de Materias')

@section('content')
<!-- CDN de SheetJS para procesar Excel en el cliente -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<div class="glass-card">
    
    <!-- Fila de buscador y botones de acción -->
    <div style="display: flex; justify-content: space-between; align-items: center; gap: 1rem; margin-bottom: 1.5rem; flex-wrap: wrap;">
        
        <!-- Buscador -->
        <form method="GET" action="{{ route('materias.index') }}" style="flex: 1; max-width: 400px; display: flex;">
            <div class="search-box" style="width: 100%; display: flex; align-items: center; background: white; border: 1px solid var(--border-subtle); padding: 0.5rem 0.75rem; border-radius: 8px; gap: 0.5rem;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: var(--text-muted);"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" name="search" placeholder="Buscar por código, nombre o área..." value="{{ request('search') }}" style="border: none; outline: none; width: 100%; color: var(--text-primary); font-size: 0.9rem;">
            </div>
        </form>

        <!-- Botones -->
        <div style="display: flex; gap: 0.75rem;">
            <button type="button" class="btn btn-secondary" id="btnDownloadTemplate" style="font-weight: 600; padding: 0.5rem 1.25rem; border-radius: 8px; cursor: pointer; border: 1px solid var(--border-subtle); background: white; color: var(--text-secondary);">Plantilla Excel</button>
            <button type="button" class="btn btn-primary" id="btnOpenAddMateriaModal" style="font-weight: 600; padding: 0.5rem 1.25rem; border-radius: 8px; cursor: pointer; border: none; background-color: var(--accent-primary); color: white;">Agregar Materia</button>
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
        <p id="uploadZoneText" style="font-weight: 500; font-size: 0.95rem; color: var(--text-primary); margin: 0 0 0.25rem 0;">Arrastra tu archivo Excel aquí o haz clic para subir materias</p>
        <span id="uploadZoneSubtext" style="font-size: 0.8rem; color: var(--text-muted); display: block;">Formatos admitidos: .xlsx, .xls (Columnas: Código, Nombre, Área)</span>
    </div>

    <!-- Tabla de Materias -->
    <div class="table-container">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Nombre de Materia</th>
                    <th>Área Académica</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($materias as $materia)
                    <tr>
                        <td style="font-weight: 600; color: var(--accent-primary);">{{ $materia->codigo }}</td>
                        <td>{{ $materia->nombre }}</td>
                        <td style="color: var(--text-secondary);">{{ $materia->area_academica }}</td>
                        <td>
                            <div class="table-actions">
                                <button class="btn-icon btn-edit-materia" title="Editar Materia"
                                        data-id="{{ $materia->id_materia }}"
                                        data-nombre="{{ $materia->nombre }}"
                                        data-area="{{ $materia->area_academica }}"
                                        data-codigo="{{ $materia->codigo }}"
                                        data-estado="{{ $materia->estado }}">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                </button>
                                <button class="btn-icon delete btn-deactivate-materia" title="Desactivar Materia"
                                        data-id="{{ $materia->id_materia }}"
                                        data-name="{{ $materia->nombre }}">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 3rem; color: var(--text-muted); font-style: italic;">
                            No se encontraron materias registradas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Estructura del Modal "Agregar Materia" -->
<div class="modal-overlay" id="addMateriaModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title" style="color: var(--text-primary); font-family: var(--font-heading);">Agregar Materia</h3>
            <button class="btn-close-modal" id="btnCloseModalX">&times;</button>
        </div>
        <form action="{{ route('materias.store') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div>
                    <label style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 0.4rem;">Código de Materia</label>
                    <input type="text" name="codigo" class="modal-form-input" placeholder="Ej. MAT-7" required>
                </div>
                
                <div>
                    <label style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 0.4rem;">Nombre de Materia</label>
                    <input type="text" name="nombre" class="modal-form-input" placeholder="Ej. Matemáticas" required>
                </div>

                <div>
                    <label style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 0.4rem;">Área Académica</label>
                    <input type="text" name="area_academica" class="modal-form-input" placeholder="Ej. Ciencias Exactas" required>
                </div>

                <div style="display: flex; align-items: center; gap: 0.5rem; margin-top: 0.5rem;">
                    <input type="checkbox" name="estado" value="1" checked id="chkEstado" style="width: 16px; height: 16px; cursor: pointer;">
                    <label for="chkEstado" style="font-size: 0.85rem; color: var(--text-secondary); cursor: pointer; font-weight: 600;">Materia Activa</label>
                </div>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="btnCancelModal" style="border: 1px solid var(--border-subtle); background: white; color: var(--text-secondary); padding: 0.5rem 1.25rem; border-radius: 8px; font-weight: 600; cursor: pointer;">Cancelar</button>
                <button type="submit" class="btn btn-primary" style="background-color: var(--accent-primary); border: none; color: white; padding: 0.5rem 1.25rem; border-radius: 8px; font-weight: 600; cursor: pointer;">Guardar</button>
            </div>
        </form>
    </div>
</div>

<!-- Estructura del Modal "Editar Materia" -->
<div class="modal-overlay" id="editMateriaModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title" style="color: var(--text-primary); font-family: var(--font-heading);">Editar Materia</h3>
            <button class="btn-close-modal" id="btnEditCloseModalX">&times;</button>
        </div>
        <form action="" method="POST" id="editMateriaForm">
            @csrf
            <div class="form-grid">
                <div>
                    <label style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 0.4rem;">Código de Materia</label>
                    <input type="text" name="codigo" id="edit_codigo" class="modal-form-input" required>
                </div>
                
                <div>
                    <label style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 0.4rem;">Nombre de Materia</label>
                    <input type="text" name="nombre" id="edit_nombre" class="modal-form-input" required>
                </div>

                <div>
                    <label style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 0.4rem;">Área Académica</label>
                    <input type="text" name="area_academica" id="edit_area_academica" class="modal-form-input" required>
                </div>

                <div style="display: flex; align-items: center; gap: 0.5rem; margin-top: 0.5rem;">
                    <input type="checkbox" name="estado" value="1" id="edit_chkEstado" style="width: 16px; height: 16px; cursor: pointer;">
                    <label for="edit_chkEstado" style="font-size: 0.85rem; color: var(--text-secondary); cursor: pointer; font-weight: 600;">Materia Activa</label>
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
<form id="deactivateMateriaForm" method="POST" style="display: none;">
    @csrf
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const btnDownload = document.getElementById('btnDownloadTemplate');
    const fileInput = document.getElementById('excelFileInput');
    const dropZone = document.getElementById('excelDropZone');
    const textMain = document.getElementById('uploadZoneText');
    const textSub = document.getElementById('uploadZoneSubtext');

    // Elementos del Modal Agregar
    const btnOpenModal = document.getElementById('btnOpenAddMateriaModal');
    const modal = document.getElementById('addMateriaModal');
    const btnCloseModalX = document.getElementById('btnCloseModalX');
    const btnCancelModal = document.getElementById('btnCancelModal');

    // Elementos del Modal Editar
    const editModal = document.getElementById('editMateriaModal');
    const btnEditCloseModalX = document.getElementById('btnEditCloseModalX');
    const btnEditCancelModal = document.getElementById('btnEditCancelModal');
    const editForm = document.getElementById('editMateriaForm');
    
    const editCodigo = document.getElementById('edit_codigo');
    const editNombre = document.getElementById('edit_nombre');
    const editArea = document.getElementById('edit_area_academica');
    const editChkEstado = document.getElementById('edit_chkEstado');

    // Formulario de Desactivación
    const deactivateForm = document.getElementById('deactivateMateriaForm');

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
    document.querySelectorAll('.btn-edit-materia').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const nombre = this.getAttribute('data-nombre');
            const area = this.getAttribute('data-area');
            const codigo = this.getAttribute('data-codigo');
            const estado = this.getAttribute('data-estado');

            editCodigo.value = codigo;
            editNombre.value = nombre;
            editArea.value = area;
            editChkEstado.checked = parseInt(estado) === 1;

            editForm.action = `/materias/update/${id}`;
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

    // 2.2 Acción Desactivar Materia
    document.querySelectorAll('.btn-deactivate-materia').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const id = this.getAttribute('data-id');
            const name = this.getAttribute('data-name');
            
            Swal.fire({
                title: '¿Desactivar Materia?',
                text: `¿Estás seguro de que deseas desactivar la materia ${name}?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#EF4444',
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Sí, desactivar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    deactivateForm.action = `/materias/deactivate/${id}`;
                    deactivateForm.submit();
                }
            });
        });
    });

    // 3. Descarga de Plantilla Excel Real
    btnDownload.addEventListener('click', function() {
        const wb = XLSX.utils.book_new();
        const data = [
            ["Código", "Nombre", "Área"],
            ["MAT-S7", "Matemáticas 7", "Ciencias Exactas"],
            ["ESP-S7", "Español 7", "Letras"],
            ["CIEN-S7", "Ciencias 7", "Ciencias Naturales"]
        ];
        
        const ws = XLSX.utils.aoa_to_sheet(data);
        XLSX.utils.book_append_sheet(wb, ws, "Materias");
        XLSX.writeFile(wb, "plantilla_materias.xlsx");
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
                const codigoIdx = headers.indexOf('código') !== -1 ? headers.indexOf('código') : headers.indexOf('codigo');
                const nombreIdx = headers.indexOf('nombre');
                const areaIdx = headers.indexOf('área') !== -1 ? headers.indexOf('área') : headers.indexOf('area');

                if (codigoIdx === -1 || nombreIdx === -1 || areaIdx === -1) {
                    alert('El Excel debe contener exactamente las columnas: Código, Nombre, Área');
                    return;
                }

                const materias = [];
                for (let i = 1; i < rawRows.length; i++) {
                    const row = rawRows[i];
                    if (row.length === 0 || !row[codigoIdx]) continue;

                    materias.push({
                        codigo: String(row[codigoIdx]).trim(),
                        nombre: String(row[nombreIdx]).trim(),
                        area: String(row[areaIdx]).trim()
                    });
                }

                if (materias.length === 0) {
                    alert('No se encontraron materias válidas para importar.');
                    return;
                }

                submitImport(materias);

            } catch (err) {
                console.error(err);
                alert('Ocurrió un error al procesar el archivo Excel.');
            }
        };
        reader.readAsArrayBuffer(file);
    }

    function submitImport(materias) {
        dropZone.style.pointerEvents = 'none';
        textMain.innerText = 'Importando materias en el servidor...';
        textSub.innerText = 'Por favor espera un momento.';

        fetch('{{ route("materias.import") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ materias: materias })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('¡Éxito! Se registraron correctamente ' + data.count + ' materias.');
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
        textMain.innerText = 'Arrastra tu archivo Excel aquí o haz clic para subir materias';
        textSub.innerText = 'Formatos admitidos: .xlsx, .xls (Columnas: Código, Nombre, Área)';
    }
});
</script>
@endsection
