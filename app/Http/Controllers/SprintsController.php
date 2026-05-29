<?php

namespace App\Http\Controllers;

use App\Models\Sprint;
use Illuminate\Http\Request;

class SprintsController extends Controller
{
    public function index()
    {
        return response()->json(Sprint::with(['proyectos', 'tareas'])->get());
    }

    public function store(Request $request)
    {
        $sprint = new Sprint;
        $sprint->nombre_sprint = $request->nombre_sprint;
        $sprint->fecha_sprint = $request->fecha_sprint;
        $sprint->semana_sprint = $request->semana_sprint;
        $sprint->save();

        return response()->json($sprint, 201);
    }

    public function show(string $id)
    {
        $sprint = Sprint::with(['proyectos', 'tareas'])->find($id);
        if (! $sprint) {
            return response()->json(['message' => 'Sprint no encontrado'], 404);
        }

        return response()->json($sprint);
    }

    public function update(Request $request, string $id)
    {
        $sprint = Sprint::find($id);
        if (! $sprint) {
            return response()->json(['message' => 'Sprint no encontrado'], 404);
        }

        if ($request->has('nombre_sprint')) {
            $sprint->nombre_sprint = $request->nombre_sprint;
        }
        if ($request->has('fecha_sprint')) {
            $sprint->fecha_sprint = $request->fecha_sprint;
        }
        if ($request->has('semana_sprint')) {
            $sprint->semana_sprint = $request->semana_sprint;
        }

        $sprint->save();

        return response()->json($sprint);
    }

    public function destroy(string $id)
    {
        $sprint = Sprint::find($id);
        if (! $sprint) {
            return response()->json(['message' => 'Sprint no encontrado'], 404);
        }
        $sprint->delete();

        return response()->json(['message' => 'Sprint eliminado']);
    }
}
