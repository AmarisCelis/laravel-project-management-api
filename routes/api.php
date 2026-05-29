<?php

use App\Http\Controllers\Equipos;
use App\Http\Controllers\ProyectosController;
use App\Http\Controllers\SprintsController;
use App\Http\Controllers\TareasTicketsController;
use App\Http\Controllers\UsuariosController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::apiResource('equipos', Equipos::class);
Route::apiResource('proyectos', ProyectosController::class);
Route::apiResource('sprints', SprintsController::class);
Route::apiResource('tareas_tickets', TareasTicketsController::class);
Route::apiResource('usuarios', UsuariosController::class);

// Fase 2: Rutas de Asignaciones (Pivot)
use App\Http\Controllers\AsignacionesController;

Route::post('asignar/sprint-proyecto', [AsignacionesController::class, 'asignarSprintProyecto']);
Route::post('asignar/equipo-usuario', [AsignacionesController::class, 'asignarEquipoUsuario']);
Route::post('asignar/sprint-tarea', [AsignacionesController::class, 'asignarSprintTarea']);
Route::post('asignar/sprint-tarea-usuario', [AsignacionesController::class, 'asignarSprintTareaUsuario']);


