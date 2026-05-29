<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;

class UsuariosController extends Controller
{
    public function index()
    {
        return response()->json(Usuario::with('equipos')->get());
    }

    public function store(Request $request)
    {
        $usuario = new Usuario;
        $usuario->nombre = $request->nombre;
        $usuario->apellido = $request->apellido;
        $usuario->correo = $request->correo;
        $usuario->password = bcrypt($request->password);
        $usuario->save();

        return response()->json($usuario, 201);
    }

    public function show(string $id)
    {
        $usuario = Usuario::with('equipos')->find($id);
        if (! $usuario) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        return response()->json($usuario);
    }

    public function update(Request $request, string $id)
    {
        $usuario = Usuario::find($id);
        if (! $usuario) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        if ($request->has('nombre')) {
            $usuario->nombre = $request->nombre;
        }
        if ($request->has('apellido')) {
            $usuario->apellido = $request->apellido;
        }
        if ($request->has('correo')) {
            $usuario->correo = $request->correo;
        }
        if ($request->has('password')) {
            $usuario->password = bcrypt($request->password);
        }

        $usuario->save();

        return response()->json($usuario);
    }

    public function destroy(string $id)
    {
        $usuario = Usuario::find($id);
        if (! $usuario) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }
        $usuario->delete();

        return response()->json(['message' => 'Usuario eliminado']);
    }
}
