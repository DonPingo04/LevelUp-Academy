<?php

namespace App\Services;

use App\Exceptions\GrupoLlenoException;
use App\Exceptions\GrupoNoDisponibleException;
use App\Exceptions\MatriculaDuplicadaException;
use App\Exceptions\PagadorNoVinculadoException;
use App\Models\Alumno;
use App\Models\AlumnoFamiliar;
use App\Models\Grupo;
use App\Models\Matricula;
use App\Events\MatriculaConfirmada;
use App\Services\Odoo\OdooSyncService;
use Illuminate\Support\Facades\DB;

class MatriculaService
{
    public function matricular(Alumno $alumno, Grupo $grupo, ?AlumnoFamiliar $pagador = null): Matricula
    {
        $matricula = DB::transaction(function () use ($alumno, $grupo, $pagador) {
            // Bloquea la fila del grupo: serializa las matrículas concurrentes
            $grupo = Grupo::whereKey($grupo->getKey())->lockForUpdate()->firstOrFail();

            if (! $grupo->activo) {
                throw new GrupoNoDisponibleException;
            }

            $confirmadas = Matricula::where('grupo_id', $grupo->id)
                ->where('estado', 'confirmada')->count();
            if ($confirmadas >= $grupo->capacidad) {
                throw new GrupoLlenoException;
            }

            $yaMatriculado = Matricula::where('alumno_id', $alumno->id)
                ->where('grupo_id', $grupo->id)->where('estado', 'confirmada')->exists();
            if ($yaMatriculado) {
                throw new MatriculaDuplicadaException;
            }

            if ($pagador && $pagador->alumno_id !== $alumno->id) {
                throw new PagadorNoVinculadoException;
            }

            return Matricula::create([
                'alumno_id' => $alumno->id,
                'grupo_id' => $grupo->id,
                'pagador_id' => $pagador?->id,
                'fecha_matricula' => now()->toDateString(),
                'estado' => 'confirmada',
                'estado_sincronizacion' => 'no_sincronizada',
            ]);
        });


        // Fuera de la transacción: ya está guardada
        event(new MatriculaConfirmada($matricula));

        return $matricula->load(['alumno', 'grupo', 'pagador']);
    }
}
