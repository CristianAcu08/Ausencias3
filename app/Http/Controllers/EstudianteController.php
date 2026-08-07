<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Estudiante;
use App\Models\PeriodoLectivo;
use App\Models\Seccion;
use App\Models\MatriculaEstudiante;

class EstudianteController extends Controller
{
    public function index(Request $request)
    {
        $activePeriod = PeriodoLectivo::where('estado', true)->first();
        
        $query = Estudiante::where('estado', true)->with('matriculaActiva.seccion');

        // Búsqueda por nombre o cédula
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nombre', 'like', "%{$search}%")
                  ->orWhere('apellido', 'like', "%{$search}%")
                  ->orWhere('cedula', 'like', "%{$search}%");
            });
        }

        $estudiantes = $query->orderBy('apellido')->orderBy('nombre')->get();
        $secciones = Seccion::where('estado', true)->get();

        return view('estudiantes.index', compact('estudiantes', 'activePeriod', 'secciones'));
    }

    public function import(Request $request)
    {
        $request->validate([
            'estudiantes' => 'required|array',
            'estudiantes.*.cedula' => 'required',
            'estudiantes.*.nombre' => 'required|string',
            'estudiantes.*.apellido' => 'required|string',
            'estudiantes.*.seccion' => 'required|string',
        ]);

        $activePeriod = PeriodoLectivo::where('estado', true)->first();
        if (!$activePeriod) {
            return response()->json(['error' => 'No hay período lectivo activo para realizar la matrícula.'], 422);
        }

        $count = 0;
        foreach ($request->estudiantes as $row) {
            // 1. Crear o actualizar el estudiante
            $estudiante = Estudiante::updateOrCreate([
                'cedula' => trim($row['cedula'])
            ], [
                'nombre' => trim($row['nombre']),
                'apellido' => trim($row['apellido']),
                'fecha_nacimiento' => '2000-01-01',
                'estado' => true
            ]);

            // 2. Buscar o crear la sección
            $seccionNombre = trim($row['seccion']);
            $seccion = Seccion::where('nombre_seccion', $seccionNombre)->first();
            if (!$seccion) {
                $nivel = 'Otros';
                $primerCaracter = substr($seccionNombre, 0, 1);
                if ($primerCaracter == '7') $nivel = 'Sétimo';
                elseif ($primerCaracter == '8') $nivel = 'Octavo';
                elseif ($primerCaracter == '9') $nivel = 'Noveno';
                elseif ($primerCaracter == '1') {
                    $dosCaracteres = substr($seccionNombre, 0, 2);
                    if ($dosCaracteres == '10') $nivel = 'Décimo';
                    elseif ($dosCaracteres == '11') $nivel = 'Undécimo';
                    elseif ($dosCaracteres == '12') $nivel = 'Duodécimo';
                }

                $seccion = Seccion::create([
                    'nombre_seccion' => $seccionNombre,
                    'nivel' => $nivel,
                    'guia_encargado' => 'Sin asignar',
                    'anio_lectivo' => $activePeriod->anio ?? date('Y'),
                    'estado' => true
                ]);
            }

            // 3. Crear o actualizar la matrícula en el período activo
            MatriculaEstudiante::updateOrCreate([
                'id_estudiante' => $estudiante->id_estudiante,
                'id_periodo' => $activePeriod->id_periodo
            ], [
                'id_seccion' => $seccion->id_seccion,
                'fecha_matricula' => now()
            ]);

            $count++;
        }

        return response()->json(['success' => true, 'count' => $count]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'cedula' => 'required|string|regex:/^[0-9\-]+$/|unique:estudiantes,cedula',
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'fecha_nacimiento' => 'required|date',
            'telefono' => 'nullable|string|regex:/^[0-9\-]+$/|max:20',
            'direccion' => 'nullable|string|max:250',
            'id_seccion' => 'required|exists:secciones,id_seccion',
        ]);

        $activePeriod = PeriodoLectivo::where('estado', true)->first();
        if (!$activePeriod) {
            return redirect()->back()->withErrors(['error' => 'No hay período lectivo activo para realizar la matrícula.']);
        }

        // 1. Crear el estudiante
        $estudiante = Estudiante::create([
            'cedula' => trim($request->cedula),
            'nombre' => trim($request->nombre),
            'apellido' => trim($request->apellido),
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'telefono' => $request->telefono ? trim($request->telefono) : null,
            'direccion' => $request->direccion ? trim($request->direccion) : null,
            'estado' => $request->has('estado') ? true : false,
        ]);

        // 2. Crear matrícula en la sección indicada
        MatriculaEstudiante::create([
            'id_estudiante' => $estudiante->id_estudiante,
            'id_seccion' => $request->id_seccion,
            'id_periodo' => $activePeriod->id_periodo,
            'fecha_matricula' => now(),
        ]);

        return redirect()->route('estudiantes.index')->with('success', 'Estudiante registrado con éxito.');
    }

    public function update(Request $request, $id)
    {
        $estudiante = Estudiante::findOrFail($id);
        
        $request->validate([
            'cedula' => 'required|string|regex:/^[0-9\-]+$/|unique:estudiantes,cedula,' . $id . ',id_estudiante',
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'fecha_nacimiento' => 'required|date',
            'telefono' => 'nullable|string|regex:/^[0-9\-]+$/|max:20',
            'direccion' => 'nullable|string|max:250',
            'id_seccion' => 'required|exists:secciones,id_seccion',
        ]);

        $estudiante->update([
            'cedula' => trim($request->cedula),
            'nombre' => trim($request->nombre),
            'apellido' => trim($request->apellido),
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'telefono' => $request->telefono ? trim($request->telefono) : null,
            'direccion' => $request->direccion ? trim($request->direccion) : null,
            'estado' => $request->has('estado') ? true : false,
        ]);

        $activePeriod = PeriodoLectivo::where('estado', true)->first();
        if ($activePeriod) {
            MatriculaEstudiante::updateOrCreate([
                'id_estudiante' => $estudiante->id_estudiante,
                'id_periodo' => $activePeriod->id_periodo
            ], [
                'id_seccion' => $request->id_seccion,
                'fecha_matricula' => now()
            ]);
        }

        return redirect()->route('estudiantes.index')->with('success', 'Estudiante actualizado con éxito.');
    }

    public function deactivate($id)
    {
        $estudiante = Estudiante::findOrFail($id);
        $estudiante->update(['estado' => false]);
        return redirect()->route('estudiantes.index')->with('success', 'Estudiante desactivado con éxito.');
    }
}
