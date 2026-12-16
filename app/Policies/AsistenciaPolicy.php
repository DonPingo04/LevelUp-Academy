<?php

namespace App\Policies;

use App\Rol;
use App\Models\Asistencia;
use App\Models\Sesion;
use App\Models\Usuario;
use App\Services\AccesoFamiliaService;

class AsistenciaPolicy
{
    public function __construct(private AccesoFamiliaService $acceso) {}

    // El listado lo filtra Asistencia::visiblesPara()
    public function viewAny(Usuario $usuario): bool
    {
        return true;
    }

    public function view(Usuario $usuario, Asistencia $asistencia): bool
    {
        $matricula = $asistencia->matricula;

        return match ($usuario->rol) {
            Rol::SECRETARIA => true,
            Rol::PROFESOR   => $this->esProfesorDelGrupo($usuario, $matricula->grupo->profesor_id),
            Rol::ALUMNO     => $usuario->alumno !== null
                               && (int) $matricula->alumno_id === (int) $usuario->alumno->id,
            Rol::FAMILIAR   => $usuario->familiar !== null
                               && $this->acceso->puedeVer($usuario->familiar, $matricula->alumno),
            default         => false,
        };
    }

    // Pasar lista de una sesión (POST /api/sesiones/{id}/asistencias):
    // solo el profesor del grupo de esa sesión. Secretaría NO.
    public function pasarLista(Usuario $usuario, Sesion $sesion): bool
    {
        return $usuario->rol === Rol::PROFESOR
            && $this->esProfesorDelGrupo($usuario, $sesion->grupo->profesor_id);
    }

    // Corregir una falta: solo el profesor del grupo
    public function update(Usuario $usuario, Asistencia $asistencia): bool
    {
        return $usuario->rol === Rol::PROFESOR
            && $this->esProfesorDelGrupo($usuario, $asistencia->matricula->grupo->profesor_id);
    }

    // Las asistencias no se borran, se corrigen
    public function delete(Usuario $usuario, Asistencia $asistencia): bool
    {
        return false;
    }

    private function esProfesorDelGrupo(Usuario $usuario, $profesorIdDelGrupo): bool
    {
        return $usuario->profesor !== null
            && (int) $usuario->profesor->id === (int) $profesorIdDelGrupo;
    }
}