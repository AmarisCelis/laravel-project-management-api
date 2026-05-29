<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use Illuminate\Http\Request;

class Equipos extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Traer también el proyecto al que pertenece y sus usuarios (los JOINs)
        return response()->json(Equipo::with(['proyecto', 'usuarios'])->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $equipo = new Equipo;
        $equipo->timestamps = false; // Evita el error de 'updated_at'
        $equipo->nombre_equipo = $request->nombre_equipo;
        $equipo->Proyectos_id_proyecto = $request->Proyectos_id_proyecto;
        $equipo->save();

        return response()->json($equipo, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $equipo = Equipo::with(['proyecto', 'usuarios'])->find($id);
        if (! $equipo) {
            return response()->json(['message' => 'Equipo no encontrado'], 404);
        }

        return response()->json($equipo);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $equipo = Equipo::find($id);
        if (! $equipo) {
            return response()->json(['message' => 'Equipo no encontrado'], 404);
        }

        $equipo->timestamps = false; // Evita el error de 'updated_at'

        if ($request->has('nombre_equipo')) {
            $equipo->nombre_equipo = $request->nombre_equipo;
        }
        if ($request->has('Proyectos_id_proyecto')) {
            $equipo->Proyectos_id_proyecto = $request->Proyectos_id_proyecto;
        }

        $equipo->save();

        return response()->json($equipo);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $equipo = Equipo::find($id);
        if (! $equipo) {
            return response()->json(['message' => 'Equipo no encontrado'], 404);
        }
        $equipo->delete();

        return response()->json(['message' => 'Equipo eliminado']);
    }
}
