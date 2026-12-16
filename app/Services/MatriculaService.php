<?php

namespace App\Services;

use App\Exceptions\GrupoLlenoException;
use App\Exceptions\GrupoNoDisponibleException;
use App\Exceptions\MatriculaDuplicadaException;
use App\Exceptions\PagadorNoVinculadoException;
use App\Models\Alumno;
use App\Models\Familiar;
use App\Models\Grupo;
use App\Models\Matricula;
use App\Events\MatriculaConfirmada;
use Illuminate\Support\Facades\DB;

class MatriculaService
{
    public function matricular(Alumno $alumno, Grupo $grupo, Alumno|Familiar $pagador): Matricula
    {
        $matricula = DB::transaction(function () use ($alumno, $grupo, $pagador) {
            // Bloquea la fila del grupo: serializa las matrículas concurrentes
            $grupo = Grupo::whereKey($grupo->getKey())->lockForUpdate()->firstOrFail();

            if (! $grupo->activo) {
                throw new GrupoNoDisponibleException;
            }

            $confirmadas = Matricula::where('grupo_id', $grupo->id)
                ->where('estado', 'CONFIRMADA')->count();
            if ($confirmadas >= $grupo->capacidad) {
                throw new GrupoLlenoException;
            }

            $yaMatriculado = Matricula::where('alumno_id', $alumno->id)
                ->where('grupo_id', $grupo->id)->where('estado', 'CONFIRMADA')->exists();
            if ($yaMatriculado) {
                throw new MatriculaDuplicadaException;
            }

            if ($pagador instanceof Alumno && $pagador->id !== $alumno->id) {
                throw new PagadorNoVinculadoException;
            }

            if ($pagador instanceof Familiar
                && ! $pagador->alumnos()->whereKey($alumno->id)->exists()) {
                throw new PagadorNoVinculadoException;
            }

            return Matricula::create([
                'alumno_id' => $alumno->id,
                'grupo_id' => $grupo->id,
                'pagador_id' => $pagador->id,
                'pagador_type' => $pagador->getMorphClass(),
                'fecha_matricula' => now()->toDateString(),
                'estado' => 'CONFIRMADA',
                'estado_sincronizacion' => false,
            ]);
        });


        // Fuera de la transacción: ya está guardada
        event(new MatriculaConfirmada($matricula));

        return $matricula->load(['alumno', 'grupo', 'pagador']);
    }
}
