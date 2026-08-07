<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use App\Models\PeriodoLectivo;

class ProfesorController extends Controller
{
    public function index(Request $request)
    {
        $query = Usuario::where('id_rol', 2)->where('estado', true);

        // Buscar por nombre, cedula o correo
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nombre_usuario', 'like', "%{$search}%")
                  ->orWhere('cedula', 'like', "%{$search}%")
                  ->orWhere('correo', 'like', "%{$search}%");
            });
        }

        $profesores = $query->orderBy('nombre_usuario')->get();
        $activePeriod = PeriodoLectivo::where('estado', true)->first();

        return view('profesores.index', compact('profesores', 'activePeriod'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cedula' => 'required|string|regex:/^[0-9\-]+$/|unique:usuarios,cedula',
            'nombre_usuario' => 'required|string|max:100|unique:usuarios,nombre_usuario',
            'correo' => 'required|email|unique:usuarios,correo',
            'telefono' => 'nullable|string|regex:/^[0-9\-]+$/|max:20',
        ]);

        Usuario::create([
            'cedula' => trim($request->cedula),
            'nombre_usuario' => trim($request->nombre_usuario),
            'nombre' => trim($request->nombre_usuario), // Guardar nombre completo también en la nueva columna
            'correo' => trim($request->correo),
            'telefono' => $request->telefono ? trim($request->telefono) : null,
            'contrasena' => Hash::make('123456'), // Contraseña inicial por defecto
            'id_rol' => 2, // Rol Profesor
            'estado' => $request->has('estado') ? true : false,
        ]);

        return redirect()->route('profesores.index')->with('success', 'Profesor registrado con éxito.');
    }

    public function update(Request $request, $id)
    {
        $profesor = Usuario::where('id_rol', 2)->findOrFail($id);

        $request->validate([
            'cedula' => 'required|string|regex:/^[0-9\-]+$/|unique:usuarios,cedula,' . $id . ',id_usuario',
            'nombre_usuario' => 'required|string|max:100|unique:usuarios,nombre_usuario,' . $id . ',id_usuario',
            'correo' => 'required|email|unique:usuarios,correo,' . $id . ',id_usuario',
            'telefono' => 'nullable|string|regex:/^[0-9\-]+$/|max:20',
        ]);

        $profesor->update([
            'cedula' => trim($request->cedula),
            'nombre_usuario' => trim($request->nombre_usuario),
            'nombre' => trim($request->nombre_usuario), // Guardar nombre completo también en la nueva columna
            'correo' => trim($request->correo),
            'telefono' => $request->telefono ? trim($request->telefono) : null,
            'estado' => $request->has('estado') ? true : false,
        ]);

        return redirect()->route('profesores.index')->with('success', 'Profesor actualizado con éxito.');
    }

    public function deactivate($id)
    {
        $profesor = Usuario::where('id_rol', 2)->findOrFail($id);
        $profesor->update(['estado' => false]);
        return redirect()->route('profesores.index')->with('success', 'Profesor desactivado con éxito.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'profesores' => 'required|array',
            'profesores.*.cedula' => 'required',
            'profesores.*.nombre' => 'required|string',
            'profesores.*.correo' => 'required|email',
            'profesores.*.telefono' => 'nullable',
        ]);

        $count = 0;
        foreach ($request->profesores as $row) {
            Usuario::updateOrCreate([
                'cedula' => trim($row['cedula'])
            ], [
                'nombre_usuario' => trim($row['nombre']),
                'nombre' => trim($row['nombre']), // Guardar nombre completo también en la nueva columna
                'correo' => trim($row['correo']),
                'telefono' => !empty($row['telefono']) ? trim($row['telefono']) : null,
                'contrasena' => Hash::make('123456'),
                'id_rol' => 2, // Rol Profesor
                'estado' => true
            ]);

            $count++;
        }

        return response()->json(['success' => true, 'count' => $count]);
    }
}
