<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AsistenciaController;

use App\Http\Controllers\AsignacionController;
use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\SeccionController;
use App\Http\Controllers\ProfesorController;

use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\MateriaController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\PeriodoLectivoController;

Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Password Reset Routes
Route::get('/password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/password/reset/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/password/reset', [ForgotPasswordController::class, 'resetPassword'])->name('password.update');

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');
Route::get('/asistencia/secciones', [AsistenciaController::class, 'secciones'])->middleware('auth')->name('asistencia.secciones');
Route::get('/asistencia/control/{id_asignacion}', [AsistenciaController::class, 'control'])->middleware('auth')->name('asistencia.control');

Route::get('/asignaciones', [AsignacionController::class, 'index'])->middleware('auth')->name('asignaciones.index');
Route::post('/asignaciones/toggle', [AsignacionController::class, 'toggle'])->middleware('auth')->name('asignaciones.toggle');
Route::get('/asignaciones/get-materias/{id_usuario}/{id_seccion}', [AsignacionController::class, 'getMaterias'])->middleware('auth')->name('asignaciones.get_materias');
Route::post('/asignaciones/save-materias', [AsignacionController::class, 'saveMaterias'])->middleware('auth')->name('asignaciones.save_materias');

Route::get('/estudiantes', [EstudianteController::class, 'index'])->middleware('auth')->name('estudiantes.index');
Route::post('/estudiantes', [EstudianteController::class, 'store'])->middleware('auth')->name('estudiantes.store');
Route::post('/estudiantes/update/{id}', [EstudianteController::class, 'update'])->middleware('auth')->name('estudiantes.update');
Route::post('/estudiantes/deactivate/{id}', [EstudianteController::class, 'deactivate'])->middleware('auth')->name('estudiantes.deactivate');
Route::post('/estudiantes/import', [EstudianteController::class, 'import'])->middleware('auth')->name('estudiantes.import');

Route::get('/secciones', [SeccionController::class, 'index'])->middleware('auth')->name('secciones.index');
Route::post('/secciones', [SeccionController::class, 'store'])->middleware('auth')->name('secciones.store');
Route::post('/secciones/update/{id}', [SeccionController::class, 'update'])->middleware('auth')->name('secciones.update');
Route::post('/secciones/deactivate/{id}', [SeccionController::class, 'deactivate'])->middleware('auth')->name('secciones.deactivate');
Route::post('/secciones/import', [SeccionController::class, 'import'])->middleware('auth')->name('secciones.import');

Route::get('/materias', [MateriaController::class, 'index'])->middleware('auth')->name('materias.index');
Route::post('/materias', [MateriaController::class, 'store'])->middleware('auth')->name('materias.store');
Route::post('/materias/update/{id}', [MateriaController::class, 'update'])->middleware('auth')->name('materias.update');
Route::post('/materias/deactivate/{id}', [MateriaController::class, 'deactivate'])->middleware('auth')->name('materias.deactivate');
Route::post('/materias/import', [MateriaController::class, 'import'])->middleware('auth')->name('materias.import');

Route::get('/profesores', [ProfesorController::class, 'index'])->middleware('auth')->name('profesores.index');
Route::post('/profesores', [ProfesorController::class, 'store'])->middleware('auth')->name('profesores.store');
Route::post('/profesores/update/{id}', [ProfesorController::class, 'update'])->middleware('auth')->name('profesores.update');
Route::post('/profesores/deactivate/{id}', [ProfesorController::class, 'deactivate'])->middleware('auth')->name('profesores.deactivate');
Route::post('/profesores/import', [ProfesorController::class, 'import'])->middleware('auth')->name('profesores.import');

Route::get('/usuarios', [UsuarioController::class, 'index'])->middleware('auth')->name('usuarios.index');
Route::post('/usuarios', [UsuarioController::class, 'store'])->middleware('auth')->name('usuarios.store');
Route::post('/usuarios/update/{id}', [UsuarioController::class, 'update'])->middleware('auth')->name('usuarios.update');
Route::post('/usuarios/deactivate/{id}', [UsuarioController::class, 'deactivate'])->middleware('auth')->name('usuarios.deactivate');

Route::get('/periodos', [PeriodoLectivoController::class, 'index'])->middleware('auth')->name('periodos.index');
Route::post('/periodos', [PeriodoLectivoController::class, 'store'])->middleware('auth')->name('periodos.store');
Route::post('/periodos/update/{id}', [PeriodoLectivoController::class, 'update'])->middleware('auth')->name('periodos.update');
Route::post('/periodos/activate/{id}', [PeriodoLectivoController::class, 'activate'])->middleware('auth')->name('periodos.activate');
Route::post('/periodos/deactivate/{id}', [PeriodoLectivoController::class, 'deactivate'])->middleware('auth')->name('periodos.deactivate');

Route::get('/reportes', [ReporteController::class, 'index'])->middleware('auth')->name('reportes.index');
Route::get('/reportes/data', [ReporteController::class, 'getData'])->middleware('auth')->name('reportes.data');

Route::get('/asistencia/registrar/{id_asignacion}', [AsistenciaController::class, 'registrar'])->middleware('auth')->name('asistencia.registrar');
Route::get('/asistencia/historial/{id_asignacion}', [AsistenciaController::class, 'getHistorial'])->middleware('auth')->name('asistencia.historial');
Route::post('/asistencia/guardar', [AsistenciaController::class, 'guardar'])->middleware('auth')->name('asistencia.guardar');

Route::get('/asistencia/justificaciones/{id_asignacion}', [AsistenciaController::class, 'justificaciones'])->middleware('auth')->name('asistencia.justificaciones');
Route::get('/asistencia/justificaciones-datos/{id_asignacion}', [AsistenciaController::class, 'getJustificacionesDatos'])->middleware('auth')->name('asistencia.justificaciones_datos');
Route::post('/asistencia/justificar', [AsistenciaController::class, 'justificar'])->middleware('auth')->name('asistencia.justificar');
Route::post('/asistencia/injustificar', [AsistenciaController::class, 'injustificar'])->middleware('auth')->name('asistencia.injustificar');
