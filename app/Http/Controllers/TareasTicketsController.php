<?php

namespace App\Http\Controllers;

use App\Models\TareaTicket;
use Illuminate\Http\Request;

class TareasTicketsController extends Controller
{
    public function index()
    {
        return response()->json(TareaTicket::with('sprints')->get());
    }

    public function store(Request $request)
    {
        $tarea = new TareaTicket;
        $tarea->nombre_tarea = $request->nombre_tarea;
        $tarea->tipo_tarea_id_tipo_tarea = $request->tipo_tarea_id_tipo_tarea;
        $tarea->prioridad = $request->prioridad;
        $tarea->estado = $request->estado;
        $tarea->estimacion = $request->estimacion;
        $tarea->fecha_finalizacion = $request->fecha_finalizacion;
        $tarea->save();

        return response()->json($tarea, 201);
    }

    public function show(string $id)
    {
        $tarea = TareaTicket::with('sprints')->find($id);
        if (! $tarea) {
            return response()->json(['message' => 'Tarea no encontrada'], 404);
        }

        return response()->json($tarea);
    }

    public function update(Request $request, string $id)
    {
        $tarea = TareaTicket::find($id);
        if (! $tarea) {
            return response()->json(['message' => 'Tarea no encontrada'], 404);
        }

        if ($request->has('nombre_tarea')) {
            $tarea->nombre_tarea = $request->nombre_tarea;
        }
        if ($request->has('tipo_tarea_id_tipo_tarea')) {
            $tarea->tipo_tarea_id_tipo_tarea = $request->tipo_tarea_id_tipo_tarea;
        }
        if ($request->has('prioridad')) {
            $tarea->prioridad = $request->prioridad;
        }
        if ($request->has('estado')) {
            $tarea->estado = $request->estado;
        }
        if ($request->has('estimacion')) {
            $tarea->estimacion = $request->estimacion;
        }
        if ($request->has('fecha_finalizacion')) {
            $tarea->fecha_finalizacion = $request->fecha_finalizacion;
        }

        $tarea->save();

        return response()->json($tarea);
    }

    public function destroy(string $id)
    {
        $tarea = TareaTicket::find($id);
        if (! $tarea) {
            return response()->json(['message' => 'Tarea no encontrada'], 404);
        }
        $tarea->delete();

        return response()->json(['message' => 'Tarea eliminada']);
    }
}
