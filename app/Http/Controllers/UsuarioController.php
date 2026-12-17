<?php

namespace App\Http\Controllers;

use App\Http\Requests\PerfilRequest;
use App\Http\Resources\UsuarioResource;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class UsuarioController extends Controller
{
    // GET /api/usuario
    public function me(Request $request): UsuarioResource
    {
        return new UsuarioResource($request->user());
    }

    // PATCH /api/usuario: solo teléfono y email. Siempre actúa sobre el usuario autenticado,
    // nunca sobre un id recibido, así que no hace falta Policy.
    public function actualizarPerfil(PerfilRequest $request): UsuarioResource
    {
        $usuario = $request->user();
        $usuario->update($request->validated());

        return new UsuarioResource($usuario->refresh());
    }

    // PATCH /api/usuario/password: pide la contraseña actual
    public function cambiarPassword(Request $request): Response
    {
        $datos = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $request->user()->update(['password' => $datos['password']]);   // el cast 'hashed' lo cifra

        return response()->noContent();
    }

    // PATCH /api/usuarios/{usuario}/password: secretaría restablece la de otra persona
    public function restablecerPassword(Request $request, Usuario $usuario): Response
    {
        Gate::authorize('restablecerPassword', $usuario);

        $datos = $request->validate(['password' => ['required', 'string', 'min:8']]);
        $usuario->update(['password' => $datos['password']]);

        return response()->noContent();
    }
}