<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Seccion;
use App\Models\PeriodoLectivo;
use App\Models\MatriculaEstudiante;
use App\Models\AsignacionDocente;
use App\Models\Asistencia;
use App\Models\Materia;
use Illuminate\Support\Facades\Auth;

class ReporteController extends Controller
{
    /**
     * Verificar permisos y obtener los IDs de secciones permitidas.
     */
    private function getPermittedSectionIds($activePeriodId)
    {
        $role = Auth::user()->id_rol;

        if ($role == 1 || $role == 3) {
            // Administrador y Orientación ven todas las secciones
            return Seccion::where('estado', true)->pluck('id_seccion')->toArray();
        } elseif ($role == 2) {
            // Profesores solo ven sus secciones asignadas
            return AsignacionDocente::where('id_usuario', Auth::user()->id_usuario)
                ->where('id_periodo', $activePeriodId)
                ->where('estado', true)
                ->pluck('id_seccion')
                ->unique()
                ->toArray();
        }

        return [];
    }

    public function index()
    {
        $role = Auth::user()->id_rol;
        if (!in_array($role, [1, 2, 3])) {
            abort(403, 'Acceso no autorizado');
        }

        $activePeriod = PeriodoLectivo::where('estado', true)->first();
        $permittedIds = $this->getPermittedSectionIds($activePeriod->id_periodo ?? 0);

        $secciones = Seccion::whereIn('id_seccion', $permittedIds)
            ->where('estado', true)
            ->orderBy('nombre_seccion')
            ->get();

        // Obtener materias activas
        $materias = Materia::where('estado', true)->orderBy('nombre')->get();

        return view('reportes.index', compact('secciones', 'activePeriod', 'materias'));
    }

    public function getData(Request $request)
    {
        $role = Auth::user()->id_rol;
        if (!in_array($role, [1, 2, 3])) {
            return response()->json(['error' => 'Acceso no autorizado'], 403);
        }

        $request->validate([
            'id_seccion' => 'required|exists:secciones,id_seccion',
            'desde' => 'required|date',
            'hasta' => 'required|date',
            'id_materia' => 'nullable|exists:materias,id_materia'
        ]);

        $activePeriod = PeriodoLectivo::where('estado', true)->first();
        $permittedIds = $this->getPermittedSectionIds($activePeriod->id_periodo ?? 0);

        if (!in_array($request->id_seccion, $permittedIds)) {
            return response()->json(['error' => 'Acceso no autorizado a esta sección'], 403);
        }

        // Obtener estudiantes matriculados
        $matriculas = MatriculaEstudiante::where('id_seccion', $request->id_seccion)
            ->where('id_periodo', $activePeriod->id_periodo ?? 0)
            ->whereHas('estudiante', function($q) {
                $q->where('estado', true);
            })
            ->with('estudiante')
            ->get();

        $students = $matriculas->map(function($m) {
            return [
                'id' => $m->id_estudiante,
                'cedula' => $m->estudiante->cedula,
                'nombre_completo' => trim($m->estudiante->nombre . ' ' . $m->estudiante->apellido),
            ];
        })->sortBy('nombre_completo')->values();

        // Obtener asignaciones de la sección, opcionalmente filtrado por materia
        $asignacionQuery = AsignacionDocente::where('id_seccion', $request->id_seccion)
            ->where('id_periodo', $activePeriod->id_periodo ?? 0)
            ->where('estado', true);

        if ($request->filled('id_materia')) {
            $asignacionQuery->where('id_materia', $request->id_materia);
        }

        $asignacionIds = $asignacionQuery->pluck('id_asignacion');

        // Obtener registros de asistencia en el rango de fechas
        $attendanceRecords = Asistencia::whereIn('id_asignacion', $asignacionIds)
            ->whereBetween('fecha', [$request->desde, $request->hasta])
            ->get();

        // Obtener fechas únicas con tomas de asistencia
        $dates = $attendanceRecords->pluck('fecha')->unique()->sort()->values();

        return response()->json([
            'students' => $students,
            'dates' => $dates,
            'attendance' => $attendanceRecords->map(function($att) {
                return [
                    'id_estudiante' => $att->id_estudiante,
                    'fecha' => $att->fecha,
                    'estado' => $att->estado_asistencia,
                ];
            })
        ]);
    }
}
