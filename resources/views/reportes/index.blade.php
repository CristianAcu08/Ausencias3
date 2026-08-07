@extends('layouts.app')

@section('title', 'Reporte General de Asistencia - Control de Ausencias')
@section('page-title', 'Reporte General de Asistencia')

@section('content')
<!-- Cargar SheetJS en el cliente para exportación a Excel -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<div class="glass-card" style="padding: 2rem; border-radius: 16px; background-color: var(--bg-glass); box-shadow: var(--shadow-main);">
    
    <!-- Filtros de fecha, sección y materia -->
    <div style="display: flex; justify-content: space-between; align-items: flex-end; gap: 1.5rem; margin-bottom: 2rem; flex-wrap: wrap;">
        
        <div style="display: flex; gap: 1.5rem; align-items: center; flex-wrap: wrap; flex-grow: 1;">
            <!-- Sección -->
            <div style="display: flex; flex-direction: column; gap: 0.4rem;">
                <label for="rep-section-select" style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary);">Sección</label>
                <select id="rep-section-select" style="min-width: 200px; padding: 0.6rem 1rem; border-radius: 8px; border: none; background-color: #CBE0F2; color: #0D2B52; font-weight: 600; outline: none; cursor: pointer;">
                    @forelse($secciones as $seccion)
                        <option value="{{ $seccion->id_seccion }}">{{ $seccion->nombre_seccion }}</option>
                    @empty
                        <option value="">Sin secciones disponibles</option>
                    @endforelse
                </select>
            </div>

            <!-- Materia -->
            <div style="display: flex; flex-direction: column; gap: 0.4rem;">
                <label for="rep-materia-select" style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary);">Materia</label>
                <select id="rep-materia-select" style="min-width: 220px; padding: 0.6rem 1rem; border-radius: 8px; border: none; background-color: #CBE0F2; color: #0D2B52; font-weight: 600; outline: none; cursor: pointer;">
                    <option value="">Todas las Materias</option>
                    @foreach($materias as $materia)
                        <option value="{{ $materia->id_materia }}">{{ $materia->nombre }} ({{ $materia->codigo }})</option>
                    @endforeach
                </select>
            </div>

            <!-- Desde -->
            <div style="display: flex; flex-direction: column; gap: 0.4rem;">
                <label for="rep-start-date" style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary);">Desde</label>
                <input type="date" id="rep-start-date" style="padding: 0.55rem 1rem; border-radius: 8px; border: none; background-color: #CBE0F2; color: #0D2B52; font-weight: 600; outline: none; cursor: pointer;">
            </div>

            <!-- Hasta -->
            <div style="display: flex; flex-direction: column; gap: 0.4rem;">
                <label for="rep-end-date" style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary);">Hasta</label>
                <input type="date" id="rep-end-date" style="padding: 0.55rem 1rem; border-radius: 8px; border: none; background-color: #CBE0F2; color: #0D2B52; font-weight: 600; outline: none; cursor: pointer;">
            </div>
        </div>

        <!-- Botón Exportar Excel -->
        <div>
            <button class="btn" id="btn-export-excel" style="background-color: #E6F7F0; border: 1px solid #10B981; color: #10B981; font-weight: 700; border-radius: 8px; cursor: pointer; padding: 0.6rem 1.5rem; display: inline-flex; align-items: center; gap: 0.5rem; transition: var(--transition-smooth); font-family: var(--font-heading);">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                Exportar Excel
            </button>
        </div>
    </div>

    <!-- Previsualización de reporte -->
    <div class="table-container" style="overflow-x: auto; border: 1px solid var(--border-subtle); border-radius: 8px;">
        <table class="custom-table" id="report-preview-table">
            <thead id="report-table-header">
                <!-- Cabeceras generadas dinámicamente -->
            </thead>
            <tbody id="report-table-body">
                <!-- Datos cargados dinámicamente -->
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sectionSelect = document.getElementById('rep-section-select');
    const materiaSelect = document.getElementById('rep-materia-select');
    const startInput = document.getElementById('rep-start-date');
    const endInput = document.getElementById('rep-end-date');
    const btnExport = document.getElementById('btn-export-excel');
    const thead = document.getElementById('report-table-header');
    const tbody = document.getElementById('report-table-body');

    // 1. Establecer fechas por defecto
    const today = new Date();
    const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
    
    // Formatear a YYYY-MM-DD
    const formatDateInput = (dateObj) => {
        const y = dateObj.getFullYear();
        const m = String(dateObj.getMonth() + 1).padStart(2, '0');
        const d = String(dateObj.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    };

    startInput.value = formatDateInput(firstDay);
    endInput.value = formatDateInput(today);

    // Formatear fechas de la cabecera (DD/MM)
    const formatHeaderDate = (dateStr) => {
        const parts = dateStr.split('-');
        if (parts.length === 3) {
            return `${parts[2]}/${parts[1]}`;
        }
        return dateStr;
    };

    // 2. Cargar reporte vía AJAX
    async function loadReport() {
        const sectionId = sectionSelect.value;
        const start = startInput.value;
        const end = endInput.value;
        const materiaId = materiaSelect.value;

        if (!sectionId || !start || !end) {
            thead.innerHTML = '';
            tbody.innerHTML = `<tr><td style="text-align:center; padding: 2rem; color:var(--text-muted)">Seleccione los filtros para procesar el reporte.</td></tr>`;
            return;
        }

        // Mostrar cargando
        tbody.innerHTML = `<tr><td style="text-align:center; padding: 2rem; color:var(--text-muted)">Cargando reporte...</td></tr>`;

        try {
            let url = `/reportes/data?id_seccion=${sectionId}&desde=${start}&hasta=${end}`;
            if (materiaId) {
                url += `&id_materia=${materiaId}`;
            }
            
            const response = await fetch(url);
            if (!response.ok) throw new Error('Error al cargar reporte');
            const data = await response.json();

            const { students, dates, attendance } = data;

            if (students.length === 0) {
                thead.innerHTML = '';
                tbody.innerHTML = `<tr><td style="text-align:center; padding: 2rem; color:var(--text-muted)">No hay estudiantes matriculados en esta sección.</td></tr>`;
                return;
            }

            // Generar Cabeceras
            let headerHtml = `<tr><th>Identificación</th><th>Estudiante</th>`;
            dates.forEach(d => {
                headerHtml += `<th style="text-align:center; min-width:80px">${formatHeaderDate(d)}</th>`;
            });
            headerHtml += `<th style="text-align:center">Asistencia %</th></tr>`;
            thead.innerHTML = headerHtml;

            // Generar Cuerpo
            if (dates.length === 0) {
                tbody.innerHTML = `<tr><td colspan="${2 + dates.length + 1}" style="text-align:center; padding: 3rem; color:var(--text-muted); font-style: italic;">No se registran tomas de asistencia en este rango de fechas para los filtros seleccionados.</td></tr>`;
                return;
            }

            tbody.innerHTML = students.map(st => {
                let rowHtml = `<tr>
                    <td style="font-weight:600; color: var(--text-primary);">${st.cedula}</td>
                    <td style="font-weight:500;">${st.nombre_completo}</td>`;
                
                let attended = 0;
                let total = 0;

                dates.forEach(d => {
                    const rec = attendance.find(x => x.id_estudiante === st.id && x.fecha === d);
                    const status = rec ? rec.estado : '-';
                    
                    let colorStyle = 'color: var(--text-muted)';
                    if (status === 'Presente' || status === 'P') { 
                        colorStyle = 'color: var(--status-p); font-weight:700'; 
                        attended++; 
                        total++; 
                    } else if (status === 'Ausente' || status === 'A') { 
                        colorStyle = 'color: var(--status-a); font-weight:700'; 
                        total++; 
                    } else if (status === 'Tarde' || status === 'T') { 
                        colorStyle = 'color: var(--status-t); font-weight:700'; 
                        attended++; 
                        total++; 
                    } else if (status === 'Justificada' || status === 'J') { 
                        colorStyle = 'color: var(--status-j); font-weight:700'; 
                        attended++; 
                        total++; 
                    }

                    // Mostrar versión simplificada (P, A, T, J)
                    let statusShort = '-';
                    if (status !== '-') {
                        statusShort = status.charAt(0).toUpperCase();
                    }

                    rowHtml += `<td style="text-align:center; ${colorStyle}">${statusShort}</td>`;
                });

                // Calcular porcentaje
                const rate = total > 0 ? Math.round((attended / total) * 100) : 100;
                let rateColor = 'var(--status-p)';
                if (rate < 75) rateColor = 'var(--status-a)';
                else if (rate < 90) rateColor = 'var(--status-t)';

                rowHtml += `<td style="text-align:center; font-weight:800; color: ${rateColor}">${rate}%</td></tr>`;
                return rowHtml;
            }).join('');

        } catch (error) {
            console.error(error);
            thead.innerHTML = '';
            tbody.innerHTML = `<tr><td style="text-align:center; padding: 2rem; color:var(--status-a); font-weight:600;">Ocurrió un error al procesar el reporte.</td></tr>`;
        }
    }

    // 3. Listener de cambios en los filtros
    sectionSelect.addEventListener('change', loadReport);
    materiaSelect.addEventListener('change', loadReport);
    startInput.addEventListener('change', loadReport);
    endInput.addEventListener('change', loadReport);

    // Cargar reporte inicial
    loadReport();

    // 4. Exportar a Excel mediante SheetJS
    btnExport.addEventListener('click', function() {
        const rows = document.querySelectorAll('#report-preview-table tr');
        if (rows.length <= 1 || tbody.innerText.includes('No se registran')) {
            alert('No hay registros de asistencia que exportar en este rango.');
            return;
        }

        const wb = XLSX.utils.table_to_book(document.getElementById('report-preview-table'), { sheet: "Reporte de Asistencia" });
        
        // Obtener el nombre de la sección seleccionada para el nombre de archivo
        const secText = sectionSelect.options[sectionSelect.selectedIndex].text.replace(/[^a-zA-Z0-9]/g, '_');
        const matText = materiaSelect.value ? '_' + materiaSelect.options[materiaSelect.selectedIndex].text.replace(/[^a-zA-Z0-9]/g, '_') : '_Todas_Materias';
        const filename = `Reporte_Asistencia_${secText}${matText}_${startInput.value}_a_${endInput.value}.xlsx`;

        XLSX.writeFile(wb, filename);
    });
});
</script>
@endsection
