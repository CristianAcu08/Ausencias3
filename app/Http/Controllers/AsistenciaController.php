<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AsignacionDocente;
use App\Models\PeriodoLectivo;
use App\Models\MatriculaEstudiante;
use App\Models\Asistencia;
use App\Models\Leccion;
use Illuminate\Support\Facades\Auth;

class AsistenciaController extends Controller
{
    public function secciones()
    {
        // Validar permisos: Solo el rol de Profesor (id_rol = 2) puede ver este apartado
        if (Auth::user()->id_rol != 2) {
            abort(403, 'Acceso no autorizado');
        }

        $docenteId = Auth::user()->id_usuario;
        $activePeriod = PeriodoLectivo::where('estado', true)->first();
        
        $asignaciones = AsignacionDocente::where('id_usuario', $docenteId)
            ->where('id_periodo', $activePeriod->id_periodo ?? 0)
            ->where('estado', true)
            ->with(['seccion', 'materia'])
            ->get();

        return view('asistencia.secciones', compact('asignaciones', 'activePeriod'));
    }

    public function control($id_asignacion)
    {
        $asignacion = AsignacionDocente::with(['seccion', 'materia'])->findOrFail($id_asignacion);
        
        // Validar permisos: Solo el Profesor asignado a esta sección puede acceder
        if (Auth::user()->id_rol != 2 || $asignacion->id_usuario != Auth::user()->id_usuario) {
            abort(403, 'Acceso no autorizado');
        }

        return view('asistencia.control', compact('asignacion'));
    }

    public function registrar($id_asignacion)
    {
        // Solo el Profesor (id_rol = 2) puede registrar asistencia
        if (Auth::user()->id_rol != 2) {
            abort(403, 'Acceso no autorizado');
        }

        $asignacion = AsignacionDocente::with(['seccion', 'materia'])->findOrFail($id_asignacion);
        
        // Validar que la asignación corresponda al profesor logueado
        if ($asignacion->id_usuario != Auth::user()->id_usuario) {
            abort(403, 'Acceso no autorizado');
        }

        $activePeriod = PeriodoLectivo::where('estado', true)->first();

        // Obtener estudiantes matriculados en la sección
        $matriculas = MatriculaEstudiante::where('id_seccion', $asignacion->id_seccion)
            ->where('id_periodo', $activePeriod->id_periodo ?? 0)
            ->whereHas('estudiante', function($q) {
                $q->where('estado', true);
            })
            ->with('estudiante')
            ->get();

        $estudiantes = $matriculas->map(function($m) {
            return $m->estudiante;
        })->sortBy(function($e) {
            return trim($e->nombre . ' ' . $e->apellido);
        })->values();

        return view('asistencia.registrar', compact('asignacion', 'estudiantes', 'activePeriod'));
    }

    public function getHistorial(Request $request, $id_asignacion)
    {
        // Validar que el profesor sea el asignado
        $asignacion = AsignacionDocente::findOrFail($id_asignacion);
        if (Auth::user()->id_rol != 2 || $asignacion->id_usuario != Auth::user()->id_usuario) {
            return response()->json(['error' => 'Acceso no autorizado'], 403);
        }

        $request->validate([
            'fecha' => 'required|date'
        ]);

        // Cargar registros existentes
        $records = Asistencia::where('id_asignacion', $id_asignacion)
            ->where('fecha', $request->fecha)
            ->get(['id_estudiante', 'estado_asistencia']);

        return response()->json($records);
    }

    public function guardar(Request $request)
    {
        $request->validate([
            'id_asignacion' => 'required|exists:asignacion_docente,id_asignacion',
            'fecha' => 'required|date',
            'records' => 'required|array',
            'records.*.id_estudiante' => 'required|exists:estudiantes,id_estudiante',
            'records.*.estado' => 'required|in:P,A,T,J,Presente,Ausente,Tarde,Justificada',
        ]);

        $id_asignacion = $request->id_asignacion;
        $asignacion = AsignacionDocente::with('periodoLectivo')->findOrFail($id_asignacion);

        if (Auth::user()->id_rol != 2 || $asignacion->id_usuario != Auth::user()->id_usuario) {
            return response()->json(['error' => 'Acceso no autorizado'], 403);
        }

        // Validar que el año de la fecha corresponda al año del período lectivo de la asignación
        $periodoYear = $asignacion->periodoLectivo->anio ?? null;
        if ($periodoYear) {
            $fechaYear = (int)date('Y', strtotime($request->fecha));
            if ($fechaYear !== (int)$periodoYear) {
                return response()->json(['error' => 'La fecha seleccionada no pertenece al año lectivo activo (' . $periodoYear . ')'], 422);
            }
        }

        // 1. Resolver restricción de base de datos creando una Leccion por defecto si no existe
        $leccion = Leccion::firstOrCreate(
            ['id_asignacion_docente' => $id_asignacion, 'dia' => 'Lunes', 'numero' => 1],
            ['hora_inicio' => '07:00:00', 'hora_fin' => '08:00:00', 'estado' => true]
        );

        // 2. Mapear abreviaciones a strings de base de datos si fuera necesario
        $stateMap = [
            'P' => 'Presente',
            'A' => 'Ausente',
            'T' => 'Tarde',
            'J' => 'Justificada',
            'Presente' => 'Presente',
            'Ausente' => 'Ausente',
            'Tarde' => 'Tarde',
            'Justificada' => 'Justificada'
        ];

        // 3. Registrar o actualizar cada registro de asistencia
        foreach ($request->records as $row) {
            Asistencia::updateOrCreate([
                'id_estudiante' => $row['id_estudiante'],
                'id_asignacion' => $id_asignacion,
                'fecha' => $request->fecha,
            ], [
                'id_leccion' => $leccion->id_leccion,
                'estado_asistencia' => $stateMap[$row['estado']],
                'observacion' => $row['observacion'] ?? null,
            ]);
        }

        return response()->json(['success' => true]);
    }

    public function justificaciones($id_asignacion)
    {
        // Solo el Profesor (id_rol = 2) puede justificar asistencia
        if (Auth::user()->id_rol != 2) {
            abort(403, 'Acceso no autorizado');
        }

        $asignacion = AsignacionDocente::with(['seccion', 'materia'])->findOrFail($id_asignacion);
        
        // Validar que la asignación corresponda al profesor logueado
        if ($asignacion->id_usuario != Auth::user()->id_usuario) {
            abort(403, 'Acceso no autorizado');
        }

        $activePeriod = PeriodoLectivo::where('estado', true)->first();

        return view('asistencia.justificaciones', compact('asignacion', 'activePeriod'));
    }

    public function getJustificacionesDatos(Request $request, $id_asignacion)
    {
        $asignacion = AsignacionDocente::findOrFail($id_asignacion);
        if (Auth::user()->id_rol != 2 || $asignacion->id_usuario != Auth::user()->id_usuario) {
            return response()->json(['error' => 'Acceso no autorizado'], 403);
        }

        $request->validate([
            'fecha' => 'required|date'
        ]);

        $activePeriod = PeriodoLectivo::where('estado', true)->first();

        // 1. Obtener todos los alumnos matriculados en la sección
        $matriculas = MatriculaEstudiante::where('id_seccion', $asignacion->id_seccion)
            ->where('id_periodo', $activePeriod->id_periodo ?? 0)
            ->with('estudiante')
            ->get();

        $studentsMap = $matriculas->mapWithKeys(function($m) {
            return [$m->id_estudiante => trim($m->estudiante->nombre . ' ' . $m->estudiante->apellido)];
        })->toArray();

        $studentsCedulaMap = $matriculas->mapWithKeys(function($m) {
            return [$m->id_estudiante => $m->estudiante->cedula];
        })->toArray();

        // 2. Obtener las asistencias del día seleccionado
        $asistenciasDia = Asistencia::where('id_asignacion', $id_asignacion)
            ->where('fecha', $request->fecha)
            ->get();

        // Filtrar solo las que sean Ausente, Tarde, o Justificada
        $absencesLates = [];
        foreach ($asistenciasDia as $att) {
            if (in_array($att->estado_asistencia, ['Ausente', 'Tarde', 'Justificada'])) {
                // Parsear tipo y motivo de la observación
                $tipo = 'other';
                $motivo = $att->observacion ?? '';
                if ($att->observacion && strpos($att->observacion, '[') === 0) {
                    $endBracket = strpos($att->observacion, ']');
                    if ($endBracket !== false) {
                        $tipo = substr($att->observacion, 1, $endBracket - 1);
                        $motivo = trim(substr($att->observacion, $endBracket + 1));
                    }
                }

                $absencesLates[] = [
                    'id_estudiante' => $att->id_estudiante,
                    'nombre_completo' => $studentsMap[$att->id_estudiante] ?? 'Estudiante Desconocido',
                    'cedula' => $studentsCedulaMap[$att->id_estudiante] ?? '',
                    'estado' => $att->estado_asistencia,
                    'tipo' => $tipo,
                    'motivo' => $motivo,
                    'observacion' => $att->observacion,
                ];
            }
        }

        // 3. Obtener el historial de justificaciones de todo el año lectivo activo para esta asignación
        $historialRecords = Asistencia::where('id_asignacion', $id_asignacion)
            ->where('estado_asistencia', 'Justificada')
            ->whereYear('fecha', date('Y', strtotime($request->fecha)))
            ->orderBy('fecha', 'desc')
            ->get();

        $history = [];
        foreach ($historialRecords as $att) {
            $tipo = 'other';
            $motivo = $att->observacion ?? '';
            if ($att->observacion && strpos($att->observacion, '[') === 0) {
                $endBracket = strpos($att->observacion, ']');
                if ($endBracket !== false) {
                    $tipo = substr($att->observacion, 1, $endBracket - 1);
                    $motivo = trim(substr($att->observacion, $endBracket + 1));
                }
            }

            $history[] = [
                'id_estudiante' => $att->id_estudiante,
                'nombre_completo' => $studentsMap[$att->id_estudiante] ?? 'Estudiante Desconocido',
                'fecha' => $att->fecha,
                'tipo' => $tipo,
                'motivo' => $motivo,
            ];
        }

        return response()->json([
            'asistencia_tomada' => $asistenciasDia->count() > 0,
            'absences_lates' => $absencesLates,
            'history' => $history
        ]);
    }

    public function justificar(Request $request)
    {
        $request->validate([
            'id_asignacion' => 'required|exists:asignacion_docente,id_asignacion',
            'id_estudiante' => 'required|exists:estudiantes,id_estudiante',
            'fecha' => 'required|date',
            'tipo' => 'required|string',
            'motivo' => 'required|string|max:450',
        ]);

        $id_asignacion = $request->id_asignacion;
        $asignacion = AsignacionDocente::with('periodoLectivo')->findOrFail($id_asignacion);

        if (Auth::user()->id_rol != 2 || $asignacion->id_usuario != Auth::user()->id_usuario) {
            return response()->json(['error' => 'Acceso no autorizado'], 403);
        }

        // Validar que el año de la fecha corresponda al año del período lectivo de la asignación
        $periodoYear = $asignacion->periodoLectivo->anio ?? null;
        if ($periodoYear) {
            $fechaYear = (int)date('Y', strtotime($request->fecha));
            if ($fechaYear !== (int)$periodoYear) {
                return response()->json(['error' => 'La fecha seleccionada no pertenece al año lectivo activo (' . $periodoYear . ')'], 422);
            }
        }

        $leccion = Leccion::firstOrCreate(
            ['id_asignacion_docente' => $id_asignacion, 'dia' => 'Lunes', 'numero' => 1],
            ['hora_inicio' => '07:00:00', 'hora_fin' => '08:00:00', 'estado' => true]
        );

        // Guardar o actualizar la justificación
        Asistencia::updateOrCreate([
            'id_estudiante' => $request->id_estudiante,
            'id_asignacion' => $id_asignacion,
            'fecha' => $request->fecha,
        ], [
            'id_leccion' => $leccion->id_leccion,
            'estado_asistencia' => 'Justificada',
            'observacion' => '[' . $request->tipo . '] ' . $request->motivo,
        ]);

        return response()->json(['success' => true]);
    }

    public function injustificar(Request $request)
    {
        $request->validate([
            'id_asignacion' => 'required|exists:asignacion_docente,id_asignacion',
            'id_estudiante' => 'required|exists:estudiantes,id_estudiante',
            'fecha' => 'required|date',
        ]);

        $id_asignacion = $request->id_asignacion;
        $asignacion = AsignacionDocente::findOrFail($id_asignacion);

        if (Auth::user()->id_rol != 2 || $asignacion->id_usuario != Auth::user()->id_usuario) {
            return response()->json(['error' => 'Acceso no autorizado'], 403);
        }

        $att = Asistencia::where('id_estudiante', $request->id_estudiante)
            ->where('id_asignacion', $id_asignacion)
            ->where('fecha', $request->fecha)
            ->first();

        if ($att) {
            $att->update([
                'estado_asistencia' => 'Ausente',
                'observacion' => null
            ]);
        }

        return response()->json(['success' => true]);
    }
}
