<?php

namespace App\Policies;

use App\Enum\Rol;
use App\Models\Profesor;
use App\Models\Usuario;

class ProfesorPolicy
{
    public function viewAny(Usuario $usuario): bool
    {
        return $usuario->rol === Rol::SECRETARIA;
    }

    public function view(Usuario $usuario, Profesor $profesor): bool
    {
        return $usuario->rol === Rol::SECRETARIA
            || ($usuario->rol === Rol::PROFESOR && $usuario->profesor?->id === $profesor->id);
    }

    public function create(Usuario $usuario): bool
    {
        return $usuario->rol === Rol::SECRETARIA;
    }

    public function update(Usuario $usuario, Profesor $profesor): bool
    {
        return $usuario->rol === Rol::SECRETARIA;
    }

    // Baja lógica. El 409 si tiene grupos activos lo lanza el servicio, no la Policy.
    public function delete(Usuario $usuario, Profesor $profesor): bool
    {
        return $usuario->rol === Rol::SECRETARIA;
    }
}
