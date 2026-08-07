<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Models\Seccion;
use App\Models\AsignacionDocente;
use App\Models\PeriodoLectivo;
use App\Models\Materia;
use App\Models\Asistencia;

class AsignacionController extends Controller
{
    public function index()
    {
        $activePeriod = PeriodoLectivo::where('estado', true)->first();
        
        // Listado de profesores
        $profesores = Usuario::where('id_rol', 2)->where('estado', true)->get();
        
        // Listado de secciones
        $secciones = Seccion::where('estado', true)->get();

        // Obtener asignaciones actuales activas agrupadas para fácil búsqueda en la vista
        $asignaciones = AsignacionDocente::where('id_periodo', $activePeriod->id_periodo ?? 0)
            ->where('estado', true)
            ->with('materia')
            ->get();

        // Todas las materias activas
        $materias = Materia::where('estado', true)->orderBy('nombre')->get();

        // Materia por defecto (retrocompatibilidad)
        $materiaDefault = Materia::first();
        if (!$materiaDefault) {
            $materiaDefault = Materia::create([
                'nombre' => 'Asistencia General',
                'area_academica' => 'General',
                'codigo' => 'ASIST-GEN',
                'estado' => true
            ]);
        }

        return view('asignaciones.index', compact('profesores', 'secciones', 'asignaciones', 'activePeriod', 'materias', 'materiaDefault'));
    }

    public function getMaterias($id_usuario, $id_seccion)
    {
        $activePeriod = PeriodoLectivo::where('estado', true)->first();
        if (!$activePeriod) {
            return response()->json(['error' => 'No hay período lectivo activo'], 422);
        }

        // Obtener materias asignadas actualmente activas a este profesor en esta sección
        $asignadasIds = AsignacionDocente::where([
            'id_usuario' => $id_usuario,
            'id_seccion' => $id_seccion,
            'id_periodo' => $activePeriod->id_periodo,
            'estado' => true
        ])->pluck('id_materia')->toArray();

        // Obtener todas las materias activas
        $materias = Materia::where('estado', true)->orderBy('nombre')->get();

        // Mapear para marcar cuáles están asignadas
        $result = $materias->map(function($materia) use ($asignadasIds) {
            return [
                'id_materia' => $materia->id_materia,
                'codigo' => $materia->codigo,
                'nombre' => $materia->nombre,
                'assigned' => in_array($materia->id_materia, $asignadasIds)
            ];
        });

        return response()->json($result);
    }

    public function saveMaterias(Request $request)
    {
        $request->validate([
            'id_usuario' => 'required|exists:usuarios,id_usuario',
            'id_seccion' => 'required|exists:secciones,id_seccion',
            'materias' => 'nullable|array',
            'materias.*' => 'exists:materias,id_materia'
        ]);

        $activePeriod = PeriodoLectivo::where('estado', true)->first();
        if (!$activePeriod) {
            return response()->json(['error' => 'No hay período lectivo activo'], 422);
        }

        $id_usuario = $request->id_usuario;
        $id_seccion = $request->id_seccion;
        $materiasInput = $request->input('materias', []); // Arreglo de id_materia a asignar

        // Validar duplicados con otros docentes
        foreach ($materiasInput as $id_materia) {
            $duplicate = AsignacionDocente::where([
                'id_seccion' => $id_seccion,
                'id_materia' => $id_materia,
                'id_periodo' => $activePeriod->id_periodo,
                'estado' => true
            ])->where('id_usuario', '!=', $id_usuario)
              ->with(['docente', 'seccion'])
              ->first();

            if ($duplicate) {
                $nombreOtroProfesor = $duplicate->docente->nombre ?? $duplicate->docente->nombre_usuario ?? 'otro profesor';
                $nombreMateria = Materia::find($id_materia)->nombre ?? 'esta materia';
                $nombreSeccion = $duplicate->seccion->nombre_seccion ?? 'esta sección';
                return response()->json([
                    'error' => "La materia '{$nombreMateria}' ya está asignada a '{$nombreOtroProfesor}' en la sección '{$nombreSeccion}'."
                ], 422);
            }
        }

        // Obtener asignaciones existentes (tanto activas como inactivas) para esta combinación en este período
        $existingAssignments = AsignacionDocente::where([
            'id_usuario' => $id_usuario,
            'id_seccion' => $id_seccion,
            'id_periodo' => $activePeriod->id_periodo
        ])->get();

        $existingMateriaIds = $existingAssignments->pluck('id_materia')->toArray();

        // 1. Procesar asignaciones existentes
        foreach ($existingAssignments as $assignment) {
            if (in_array($assignment->id_materia, $materiasInput)) {
                // Si está seleccionada, nos aseguramos de que esté activa (estado = true)
                $assignment->update(['estado' => true]);
            } else {
                // Si fue desmarcada, verificamos si tiene asistencia asociada para no violar FK
                $hasAttendance = Asistencia::where('id_asignacion', $assignment->id_asignacion)->exists();
                if ($hasAttendance) {
                    // Si tiene asistencia, desactivamos la asignación de forma lógica
                    $assignment->update(['estado' => false]);
                } else {
                    // Si no tiene asistencia, la eliminamos de forma física para mantener limpia la DB
                    $assignment->delete();
                }
            }
        }

        // 2. Agregar nuevas asignaciones que no existían
        foreach ($materiasInput as $id_materia) {
            if (!in_array($id_materia, $existingMateriaIds)) {
                AsignacionDocente::create([
                    'id_usuario' => $id_usuario,
                    'id_seccion' => $id_seccion,
                    'id_periodo' => $activePeriod->id_periodo,
                    'id_materia' => $id_materia,
                    'estado' => true
                ]);
            }
        }

        return response()->json(['success' => true]);
    }

    // Método deprecado mantenido por seguridad y compatibilidad
    public function toggle(Request $request)
    {
        $request->validate([
            'id_usuario' => 'required|exists:usuarios,id_usuario',
            'id_seccion' => 'required|exists:secciones,id_seccion',
            'assigned' => 'required|boolean',
        ]);

        $activePeriod = PeriodoLectivo::where('estado', true)->first();
        if (!$activePeriod) {
            return response()->json(['error' => 'No hay período lectivo activo'], 422);
        }

        $materiaDefault = Materia::first();

        if ($request->assigned) {
            AsignacionDocente::updateOrCreate([
                'id_usuario' => $request->id_usuario,
                'id_seccion' => $request->id_seccion,
                'id_periodo' => $activePeriod->id_periodo,
                'id_materia' => $materiaDefault->id_materia,
            ], [
                'estado' => true
            ]);
        } else {
            AsignacionDocente::where([
                'id_usuario' => $request->id_usuario,
                'id_seccion' => $request->id_seccion,
                'id_periodo' => $activePeriod->id_periodo,
            ])->delete();
        }

        return response()->json(['success' => true]);
    }
}
