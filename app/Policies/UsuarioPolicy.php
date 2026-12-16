<?php

namespace App\Policies;

use App\Enum\Rol;
use App\Models\Usuario;

class UsuarioPolicy
{
    public function viewAny(Usuario $usuario): bool
    {
        return $usuario->rol === Rol::SECRETARIA;
    }

    // Restablecer la contraseña de otra persona (los alumnos sin email no pueden recuperarla por correo)
    public function restablecerPassword(Usuario $usuario, Usuario $objetivo): bool
    {
        return $usuario->rol === Rol::SECRETARIA && $usuario->id !== $objetivo->id;
    }

    // El perfil propio (PATCH /api/usuario) no pasa por Policy: siempre actúa sobre auth()->user()
}
