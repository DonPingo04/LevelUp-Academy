<?php

namespace App\Policies;

use App\Enum\Rol;
use App\Models\Familiar;
use App\Models\Usuario;

class FamiliarPolicy
{
    public function viewAny(Usuario $usuario): bool
    {
        return $usuario->rol === Rol::SECRETARIA;
    }

    // Secretaría, o el propio familiar
    public function view(Usuario $usuario, Familiar $familiar): bool
    {
        return $usuario->rol === Rol::SECRETARIA
            || ($usuario->rol === Rol::FAMILIAR && $usuario->familiar?->id === $familiar->id);
    }

    public function create(Usuario $usuario): bool
    {
        return $usuario->rol === Rol::SECRETARIA;
    }

    public function update(Usuario $usuario, Familiar $familiar): bool
    {
        return $usuario->rol === Rol::SECRETARIA;
    }

    public function delete(Usuario $usuario, Familiar $familiar): bool
    {
        return $usuario->rol === Rol::SECRETARIA;
    }
}
