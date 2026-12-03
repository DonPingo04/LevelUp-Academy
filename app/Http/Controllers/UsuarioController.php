<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Usuario::class);

        $user = $request->user();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Usuario::class);

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:usuarios',
            'email' => 'required|email|unique:usuarios',
            'telefono' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'tipo_documento' => 'required|string|max:50',
            'documento_identidad' => 'required|string|max:100|unique:usuarios',
        ]);

        $usuario = Usuario::create([
            'nombre' => $validated['nombre'],
            'apellidos' => $validated['apellidos'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'telefono' => $validated['telefono'] ?? null,
            'password' => bcrypt($validated['password']),
            'rol' => 'alumno',
            'tipo_documento' => $validated['tipo_documento'],
            'documento_identidad' => $validated['documento_identidad'],
        ]);

        return response()->json([
            'success' => true,
            'data' => $usuario,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Usuario $usuario)
    {
        $this->authorize('view', $usuario);

        return response()->json([
            'success' => true,
            'data' => $usuario,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Usuario $usuario)
    {
        $this->authorize('update', $usuario);

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:usuarios,username,'.$usuario->id,
            'email' => 'required|email|unique:usuarios,email,'.$usuario->id,
            'telefono' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:8|confirmed',
            'tipo_documento' => 'required|string|max:50',
            'documento_identidad' => 'required|string|max:100|unique:usuarios,documento_identidad,'.$usuario->id,
        ]);

        $usuario->update([
            'nombre' => $validated['nombre'],
            'apellidos' => $validated['apellidos'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'telefono' => $validated['telefono'] ?? null,
            'password' => $validated['password'] ? bcrypt($validated['password']) : $usuario->password,
            'tipo_documento' => $validated['tipo_documento'],
            'documento_identidad' => $validated['documento_identidad'],
        ]);

        return response()->json([
            'success' => true,
            'data' => $usuario,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Usuario $usuario)
    {
        $this->authorize('delete', $usuario);

        $usuario->delete();

        return response()->json([
            'success' => true,
            'message' => 'Usuario eliminado correctamente',
        ]);
    }
}
