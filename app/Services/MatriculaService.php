<?php

namespace App\Services;

use App\Events\MatriculaConfirmada;
use App\Exceptions\GrupoLlenoException;
use App\Exceptions\GrupoNoDisponibleException;
use App\Exceptions\MatriculaDuplicadaException;
use App\Exceptions\PagadorNoVinculadoException;
use App\Models\Alumno;
use App\Models\AlumnoFamiliar;
use App\Models\Grupo;
use App\Models\Matricula;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

// Sin dependencias de Odoo: la sincronización la hace un listener en cola
class MatriculaService
{
    public function matricular(Alumno $alumno, Grupo $grupo, ?AlumnoFamiliar $pagador = null): Matricula
    {
        return $this->matricularVarios($alumno, [$grupo->getKey()], $pagador)->first();
    }

    /**
     * Todo o nada: si falla un grupo, no se crea ninguna matrícula.
     * Las excepciones de negocio salen hacia el manejador, que las convierte en 409 o 422.
     */
    public function matricularVarios(Alumno $alumno, array $grupoIds, ?AlumnoFamiliar $pagador = null): Collection
    {
        // Siempre se bloquea en el mismo orden (por id) para evitar interbloqueos
        $ids = collect($grupoIds)->map(fn ($id) => (int) $id)->unique()->sort()->values();

        $matriculas = DB::transaction(function () use ($alumno, $ids, $pagador) {
            $grupos = Grupo::whereIn('id', $ids)->orderBy('id')->lockForUpdate()->get();

            if ($grupos->count() !== $ids->count()) {
                throw new GrupoNoDisponibleException;
            }

            // El pagador debe ser un vínculo de ESTE alumno (la base de datos no lo garantiza)
            if ($pagador && (int) $pagador->alumno_id !== (int) $alumno->id) {
                throw new PagadorNoVinculadoException;
            }

            return $grupos->map(fn (Grupo $grupo) => $this->crear($alumno, $grupo, $pagador));
        });

        // Fuera de la transacción: ya está todo guardado
        foreach ($matriculas as $matricula) {
            event(new MatriculaConfirmada($matricula));
        }

        return $matriculas;
    }

    // Se ejecuta con el grupo ya bloqueado
    private function crear(Alumno $alumno, Grupo $grupo, ?AlumnoFamiliar $pagador): Matricula
    {
        if (! $grupo->activo) {
            throw new GrupoNoDisponibleException;
        }

        $confirmadas = Matricula::where('grupo_id', $grupo->id)->where('estado', 'confirmada')->count();
        if ($confirmadas >= $grupo->capacidad) {
            throw new GrupoLlenoException;
        }

        $duplicada = Matricula::where('alumno_id', $alumno->id)
            ->where('grupo_id', $grupo->id)->where('estado', 'confirmada')->exists();
        if ($duplicada) {
            throw new MatriculaDuplicadaException;
        }

        return Matricula::create([
            'alumno_id'             => $alumno->id,
            'grupo_id'              => $grupo->id,
            'pagador_id'            => $pagador?->id,
            'fecha_matricula'       => now()->toDateString(),
            'estado'                => 'confirmada',
            'estado_sincronizacion' => 'no_sincronizada',
        ]);
    }
}