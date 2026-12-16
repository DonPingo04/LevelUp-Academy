<?php

namespace App\Policies;

use App\Rol;
use App\Models\Alumno;
use App\Models\Usuario;
use App\Rol as AppRol;
use App\Services\AccesoFamiliaService;

class AlumnoPolicy
{
    // La regla de acceso de la familia vive en un solo sitio (el servicio)
    public function __construct(private AccesoFamiliaService $acceso) {}

    // La Policy NO filtra filas: el listado lo filtra Alumno::visiblesPara()
    public function viewAny(Usuario $usuario): bool
    {
        return true;
    }

    public function view(Usuario $usuario, Alumno $alumno): bool
    {
        return match ($usuario->rol) {
            Rol::SECRETARIA => true,
            Rol::PROFESOR   => $this->profesorImparteAlAlumno($usuario, $alumno),
            Rol::ALUMNO     => $usuario->alumno?->id === $alumno->id,
            Rol::FAMILIAR   => $usuario->familiar !== null
                               && $this->acceso->puedeVer($usuario->familiar, $alumno),
            default         => false,
        };
    }

    public function create(Usuario $usuario): bool
    {
        return $usuario->rol === Rol::SECRETARIA;
    }

    public function update(Usuario $usuario, Alumno $alumno): bool
    {
        return $usuario->rol === Rol::SECRETARIA;
    }

    // Baja lógica (activo = false), nunca borrado
    public function delete(Usuario $usuario, Alumno $alumno): bool
    {
        return $usuario->rol === Rol::SECRETARIA;
    }

    // Ver los familiares vinculados y su estado de autorización
    public function verFamiliares(Usuario $usuario, Alumno $alumno): bool
    {
        return $usuario->rol === Rol::SECRETARIA
            || ($usuario->rol === Rol::ALUMNO && $usuario->alumno?->id === $alumno->id);
    }

    // Vincular o desvincular familiares: gestión de secretaría
    public function gestionarVinculos(Usuario $usuario, Alumno $alumno): bool
    {
        return $usuario->rol === Rol::SECRETARIA;
    }

    // Solo el propio alumno, y solo si es mayor de edad. Secretaría NO.
    public function autorizarFamilia(Usuario $usuario, Alumno $alumno): bool
    {
        return $usuario->rol === Rol::ALUMNO
            && $usuario->alumno?->id === $alumno->id
            && $alumno->esMayorDeEdad();
    }

    private function profesorImparteAlAlumno(Usuario $usuario, Alumno $alumno): bool
    {
        $profesor = $usuario->profesor;
        if (! $profesor) {
            return false;
        }

        return $alumno->matriculas()
            ->where('estado', 'confirmada')
            ->whereHas('grupo', fn ($g) => $g->where('profesor_id', $profesor->id))
            ->exists();
    }
}