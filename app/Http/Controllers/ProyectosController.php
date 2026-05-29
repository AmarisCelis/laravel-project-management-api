<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use Illuminate\Http\Request;

class ProyectosController extends Controller
{
    public function index()
    {
        return response()->json(Proyecto::with('sprints')->get());
    }

    public function store(Request $request)
    {
        $proyecto = new Proyecto;
        $proyecto->nombre_proyecto = $request->nombre_proyecto;
        $proyecto->save();

        return response()->json($proyecto, 201);
    }

    public function show(string $id)
    {
        $proyecto = Proyecto::with('sprints')->find($id);
        if (! $proyecto) {
            return response()->json(['message' => 'Proyecto no encontrado'], 404);
        }

        return response()->json($proyecto);
    }

    public function update(Request $request, string $id)
    {
        $proyecto = Proyecto::find($id);
        if (! $proyecto) {
            return response()->json(['message' => 'Proyecto no encontrado'], 404);
        }

        if ($request->has('nombre_proyecto')) {
            $proyecto->nombre_proyecto = $request->nombre_proyecto;
        }

        $proyecto->save();

        return response()->json($proyecto);
    }

    public function destroy(string $id)
    {
        $proyecto = Proyecto::find($id);
        if (! $proyecto) {
            return response()->json(['message' => 'Proyecto no encontrado'], 404);
        }
        $proyecto->delete();

        return response()->json(['message' => 'Proyecto eliminado']);
    }
}
