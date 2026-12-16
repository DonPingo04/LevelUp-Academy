<?php

namespace App\Policies;

use App\Rol;
use App\Models\Evaluacion;
use App\Models\Grupo;
use App\Models\Usuario;

class EvaluacionPolicy
{
    public function viewAny(Usuario $usuario): bool
    {
        return in_array($usuario->rol, [Rol::SECRETARIA, Rol::PROFESOR], true);
    }

    public function view(Usuario $usuario, Evaluacion $evaluacion): bool
    {
        return match ($usuario->rol) {
            Rol::SECRETARIA => true,
            Rol::PROFESOR   => $this->esProfesorDelGrupo($usuario, $evaluacion->grupo->profesor_id),
            default         => false,
        };
    }

    // Crear una evaluación en un grupo: solo su profesor (decisión: ver nota en la respuesta)
    public function create(Usuario $usuario, Grupo $grupo): bool
    {
        return $usuario->rol === Rol::PROFESOR
            && $this->esProfesorDelGrupo($usuario, $grupo->profesor_id);
    }

    public function update(Usuario $usuario, Evaluacion $evaluacion): bool
    {
        return $usuario->rol === Rol::PROFESOR
            && $this->esProfesorDelGrupo($usuario, $evaluacion->grupo->profesor_id);
    }

    // Publicar las notas (dispara el correo de la ampliación)
    public function publicar(Usuario $usuario, Evaluacion $evaluacion): bool
    {
        return $this->update($usuario, $evaluacion);
    }

    public function delete(Usuario $usuario, Evaluacion $evaluacion): bool
    {
        return false;
    }

    private function esProfesorDelGrupo(Usuario $usuario, $profesorIdDelGrupo): bool
    {
        return $usuario->profesor !== null
            && (int) $usuario->profesor->id === (int) $profesorIdDelGrupo;
    }
}