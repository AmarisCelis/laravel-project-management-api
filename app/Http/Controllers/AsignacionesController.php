<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AsignacionesController extends Controller
{
    // Une un Sprint con un Proyecto (sprints_has_proyectos)
    public function asignarSprintProyecto(Request $request)
    {
        $request->validate([
            'sprint_id' => 'required|integer',
            'proyecto_id' => 'required|integer',
        ]);

        DB::table('sprints_has_proyectos')->insert([
            'Sprints_id_sprint' => $request->sprint_id,
            'Proyectos_id_proyecto' => $request->proyecto_id,
        ]);

        return response()->json(['message' => 'Sprint asignado al proyecto correctamente'], 201);
    }

    // Une un Usuario a un Equipo (equipos_has_usuarios)
    public function asignarEquipoUsuario(Request $request)
    {
        $request->validate([
            'equipo_id' => 'required|integer',
            'usuario_id' => 'required|integer',
            'rol_id' => 'integer'
        ]);

        DB::table('equipos_has_usuarios')->insert([
            'Equipos_id_equipo' => $request->equipo_id,
            'Usuarios_id_usuario' => $request->usuario_id,
            'Roles_id_rol' => $request->rol_id ?? 1 // Asumimos rol 1 por defecto
        ]);

        return response()->json(['message' => 'Usuario asignado al equipo correctamente'], 201);
    }

    // Une una Tarea a un Sprint (sprints_has_tareas_tickets)
    public function asignarSprintTarea(Request $request)
    {
        $request->validate([
            'sprint_id' => 'required|integer',
            'tarea_id' => 'required|integer',
            'usuario_id' => 'required|integer' // Obligatorio por la base de datos
        ]);

        $data = [
            'Sprints_id_sprint' => $request->sprint_id,
            'Tareas_Tickets_id_tarea' => $request->tarea_id,
            'Usuarios_id_usuario' => $request->usuario_id
        ];

        DB::table('sprints_has_tareas_tickets')->insert($data);

        return response()->json(['message' => 'Tarea asignada al sprint correctamente'], 201);
    }

    // Asigna un Usuario a una Tarea específica dentro de un Sprint (sprints_has_tareas_tickets_has_usuarios)
    public function asignarSprintTareaUsuario(Request $request)
    {
        $request->validate([
            'sprint_id' => 'required|integer',
            'tarea_id' => 'required|integer',
            'usuario_id' => 'required|integer',
            'tipo_usuario' => 'integer'
        ]);

        DB::table('sprints_has_tareas_tickets_has_usuarios')->insert([
            'Sprints_has_Tareas_Tickets_Sprints_id_sprint' => $request->sprint_id,
            'Sprints_has_Tareas_Tickets_Tareas_Tickets_id_tarea' => $request->tarea_id,
            'Usuarios_id_usuario' => $request->usuario_id,
            'tipo_usuario' => $request->tipo_usuario ?? 1
        ]);

        return response()->json(['message' => 'Usuario asignado a la tarea del sprint correctamente'], 201);
    }
}
