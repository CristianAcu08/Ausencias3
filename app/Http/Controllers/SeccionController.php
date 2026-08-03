<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Seccion;
use App\Models\PeriodoLectivo;

class SeccionController extends Controller
{
    public function index(Request $request)
    {
        $query = Seccion::where('estado', true);

        // Buscar por nombre_seccion o nivel
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nombre_seccion', 'like', "%{$search}%")
                  ->orWhere('nivel', 'like', "%{$search}%");
            });
        }

        $secciones = $query->orderBy('nombre_seccion')->get();
        $activePeriod = PeriodoLectivo::where('estado', true)->first();

        return view('secciones.index', compact('secciones', 'activePeriod'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_seccion' => 'required|string|unique:secciones,nombre_seccion',
            'nivel' => 'required|string',
        ]);

        $activePeriod = PeriodoLectivo::where('estado', true)->first();

        Seccion::create([
            'nombre_seccion' => trim($request->nombre_seccion),
            'nivel' => trim($request->nivel),
            'guia_encargado' => 'Sin asignar',
            'anio_lectivo' => $activePeriod->anio ?? date('Y'),
            'estado' => $request->has('estado') ? true : false,
        ]);

        return redirect()->route('secciones.index')->with('success', 'Sección creada con éxito.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'secciones' => 'required|array',
            'secciones.*.id' => 'required|string',
            'secciones.*.grado' => 'required|string',
        ]);

        $activePeriod = PeriodoLectivo::where('estado', true)->first();
        $anio = $activePeriod->anio ?? date('Y');

        $count = 0;
        foreach ($request->secciones as $row) {
            $seccionNombre = trim($row['id']);
            
            // Mapear Grado a Nivel del DB
            $gradoInput = trim($row['grado']);
            $nivel = 'Otros';
            if (stripos($gradoInput, '7') !== false) $nivel = 'Sétimo';
            elseif (stripos($gradoInput, '8') !== false) $nivel = 'Octavo';
            elseif (stripos($gradoInput, '9') !== false) $nivel = 'Noveno';
            elseif (stripos($gradoInput, '10') !== false) $nivel = 'Décimo';
            elseif (stripos($gradoInput, '11') !== false) $nivel = 'Undécimo';
            elseif (stripos($gradoInput, '12') !== false) $nivel = 'Duodécimo';
            else $nivel = $gradoInput;

            Seccion::updateOrCreate([
                'nombre_seccion' => $seccionNombre
            ], [
                'nivel' => $nivel,
                'guia_encargado' => 'Sin asignar',
                'anio_lectivo' => $anio,
                'estado' => true
            ]);

            $count++;
        }

        return response()->json(['success' => true, 'count' => $count]);
    }

    public function update(Request $request, $id)
    {
        $seccion = Seccion::findOrFail($id);

        $request->validate([
            'nombre_seccion' => 'required|string|unique:secciones,nombre_seccion,' . $id . ',id_seccion',
            'nivel' => 'required|string',
        ]);

        $seccion->update([
            'nombre_seccion' => trim($request->nombre_seccion),
            'nivel' => trim($request->nivel),
            'estado' => $request->has('estado') ? true : false,
        ]);

        return redirect()->route('secciones.index')->with('success', 'Sección actualizada con éxito.');
    }

    public function deactivate($id)
    {
        $seccion = Seccion::findOrFail($id);
        $seccion->update(['estado' => false]);
        return redirect()->route('secciones.index')->with('success', 'Sección desactivada con éxito.');
    }
}
