<?php

namespace App\Policies;

use App\Models\Calificacion;
use App\Models\Evaluacion;
use App\Models\Usuario;
use App\Rol;
use App\Services\AccesoFamiliaService;
use Illuminate\Auth\Access\Response;

class CalificacionPolicy
{

    public function __construct(private AccesoFamiliaService $acceso) {}

    //El listado lo filtra Calificacion::visiblesPara()
    public function viewAny(Usuario $user): bool
    {
        return true;
    }

    public function view(Usuario $usuario, Calificacion $calificacion): bool
    {
        $matricula = $calificacion->matricula;
        $publicada = (bool) $calificacion->evaluacion->publicada;

        return match ($usuario->rol) {
            Rol::SECRETARIA => true,
            //El profesor ve las de sus grupos, también las publicadas
            Rol::PROFESOR   => $this->esProfesorDelGrupo($usuario, $matricula->grupo->professor_id),
            // Alumnado y Familia, solo las publicadas
            Rol::ALUMNO     => $publicada
                && $usuario->alumno !== null
                && (int) $matricula->alumno_id === (int) $usuario->alumno->id,
            Rol::FAMILIAR   => $publicada
                && $usuario->familiar !== null
                && $this->acceso->puedeVer($usuario->familiar, $matricula->alumno),
            default         => false,
        };
    }

    // Poner una nota en una evaluación: solo el profesor de ese grupo
    public function create(Usuario $usuario, Evaluacion $evaluacion): bool
    {
        return $usuario->rol === Rol::PROFESOR
            && $this->esProfesorDelGrupo($usuario, $evaluacion->grupo->profesor_id);
    }

    // Corregir una nota: solo el profesor del grupo (secretaría no, según el Alcance entregado)
    public function update(Usuario $usuario, Calificacion $calificacion): bool
    {
        return $usuario->rol === Rol::PROFESOR
            && $this->esProfesorDelGrupo($usuario, $calificacion->matricula->grupo->profesor_id);
    }

    // Las notas no se borran, se corrigen
    public function delete(Usuario $usuario, Calificacion $calificacion): bool
    {
        return false;
    }

    private function esProfesorDelGrupo(Usuario $usuario, $profesorIdDelGrupo): bool
    {
        return $usuario->profesor !== null
            && (int) $usuario->profesor->id === (int) $profesorIdDelGrupo;
    }
}
