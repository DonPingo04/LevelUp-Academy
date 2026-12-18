<?php

namespace App\Policies;

use App\Enum\Rol;
use App\Models\Matricula;
use App\Models\Usuario;
use App\Services\AccesoFamiliaService;

class MatriculaPolicy
{
    public function __construct(private AccesoFamiliaService $acceso) {}

    // El listado lo filtra Matricula::visiblesPara()
    public function viewAny(Usuario $usuario): bool
    {
        return true;
    }

    public function view(Usuario $usuario, Matricula $matricula): bool
    {
        return match ($usuario->rol) {
            Rol::SECRETARIA => true,
            Rol::PROFESOR   => $usuario->profesor !== null
                && (int) $matricula->grupo->profesor_id === (int) $usuario->profesor->id,
            Rol::ALUMNO     => $usuario->alumno !== null
                && (int) $matricula->alumno_id === (int) $usuario->alumno->id,
            Rol::FAMILIAR   => $usuario->familiar !== null
                && $this->acceso->puedeVer($usuario->familiar, $matricula->alumno),
            default         => false,
        };
    }

    public function create(Usuario $usuario): bool
    {
        return $usuario->rol === Rol::SECRETARIA;
    }

    // No hay PUT de matrículas: si hay un error, se da de baja y se vuelve a matricular
    public function update(Usuario $usuario, Matricula $matricula): bool
    {
        return false;
    }

    // Baja lógica (estado = baja)
    public function delete(Usuario $usuario, Matricula $matricula): bool
    {
        return $usuario->rol === Rol::SECRETARIA;
    }

    // Campos y acciones de la ampliación de Odoo: pagador, factura y sincronización
    public function verFacturacion(Usuario $usuario, Matricula $matricula): bool
    {
        return $usuario->rol === Rol::SECRETARIA;
    }

    public function sincronizar(Usuario $usuario, Matricula $matricula): bool
    {
        return $usuario->rol === Rol::SECRETARIA;
    }
}
