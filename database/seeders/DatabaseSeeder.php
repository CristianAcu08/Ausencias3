<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Insertar los Roles
        $adminRol = Rol::updateOrCreate(
            ['id_rol' => 1],
            ['nombre_rol' => 'Administrador']
        );

        $profesorRol = Rol::updateOrCreate(
            ['id_rol' => 2],
            ['nombre_rol' => 'Profesor']
        );

        $orientacionRol = Rol::updateOrCreate(
            ['id_rol' => 3],
            ['nombre_rol' => 'Orientación']
        );

        // 2. Insertar Usuarios de Demostración
        Usuario::updateOrCreate(
            ['nombre_usuario' => 'admin'],
            [
                'correo' => 'admin@nicolasaguilar.ed.cr',
                'cedula' => '1-1111-1111',
                'contrasena' => Hash::make('123'),
                'id_rol' => $adminRol->id_rol,
                'telefono' => '88888888',
                'estado' => true,
                'nombre' => 'Administrador Principal'
            ]
        );

        Usuario::updateOrCreate(
            ['nombre_usuario' => 'profesor'],
            [
                'correo' => 'profesor@nicolasaguilar.ed.cr',
                'cedula' => '2-2222-2222',
                'contrasena' => Hash::make('123'),
                'id_rol' => $profesorRol->id_rol,
                'telefono' => '77777777',
                'estado' => true,
                'nombre' => 'Carlos Mora Alfaro'
            ]
        );

        Usuario::updateOrCreate(
            ['nombre_usuario' => 'guia'],
            [
                'correo' => 'guia@nicolasaguilar.ed.cr',
                'cedula' => '3-3333-3333',
                'contrasena' => Hash::make('123'),
                'id_rol' => $orientacionRol->id_rol,
                'telefono' => '66666666',
                'estado' => true,
                'nombre' => 'Ana Rojas Castro'
            ]
        );
    }
}
