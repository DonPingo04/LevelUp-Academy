<?php

namespace App\Policies;

use App\Models\Usuario;
use App\Rol;

class MatriculaPolicy
{
    public function create(Usuario $user): bool
    {
        return $user->rol === Rol::Secretaria->value;
    }
}
