<?php

namespace App\Policies;

use App\Rol;
use App\Models\Grupo;
use App\Models\Usuario;

class GrupoPolicy
{
    // Secretaría ve todos; el profesor solo los suyos (lo filtra el scope del listado)
    public function viewAny(Usuario $usuario): bool
    {
        return in_array($usuario->rol, [Rol::SECRETARIA, Rol::PROFESOR], true);
    }

    public function view(Usuario $usuario, Grupo $grupo): bool
    {
        return match ($usuario->rol) {
            Rol::SECRETARIA => true,
            Rol::PROFESOR   => $this->esProfesorDelGrupo($usuario, $grupo),
            default         => false,
        };
    }

    public function create(Usuario $usuario): bool
    {
        return $usuario->rol === Rol::SECRETARIA;
    }

    public function update(Usuario $usuario, Grupo $grupo): bool
    {
        return $usuario->rol === Rol::SECRETARIA;
    }

    // Baja lógica; el 409 si tiene matrículas lo lanza el servicio
    public function delete(Usuario $usuario, Grupo $grupo): bool
    {
        return $usuario->rol === Rol::SECRETARIA;
    }

    public function reasignarProfesor(Usuario $usuario, Grupo $grupo): bool
    {
        return $usuario->rol === Rol::SECRETARIA;
    }

    // Franjas horarias y generación de sesiones del grupo
    public function gestionarHorario(Usuario $usuario, Grupo $grupo): bool
    {
        return $usuario->rol === Rol::SECRETARIA;
    }

    private function esProfesorDelGrupo(Usuario $usuario, Grupo $grupo): bool
    {
        return $usuario->profesor !== null
            && (int) $usuario->profesor->id === (int) $grupo->profesor_id;
    }
}