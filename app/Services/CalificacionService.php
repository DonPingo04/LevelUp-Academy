<?php

namespace App\Services;

use App\Models\Calificacion;
use App\Models\Evaluacion;
use App\Models\Matricula;
use Illuminate\Validation\ValidationException;

class CalificacionService
{
    public function poner(Evaluacion $evaluacion, Matricula $matricula, float $nota, ?string $comentario): Calificacion
    {
        // La matrícula debe ser del mismo grupo que la evaluación
        if ((int) $matricula->grupo_id !== (int) $evaluacion->grupo_id) {
            throw ValidationException::withMessages([
                'matricula_id' => ['Esa matrícula no pertenece al grupo de la evaluación.'],
            ]);
        }

        if ($matricula->estado !== 'confirmada') {
            throw ValidationException::withMessages([
                'matricula_id' => ['La matrícula está dada de baja.'],
            ]);
        }

        $existe = Calificacion::where('evaluacion_id', $evaluacion->id)
            ->where('matricula_id', $matricula->id)->exists();

        if ($existe) {
            throw ValidationException::withMessages([
                'matricula_id' => ['Ya hay una nota para este alumno en esta evaluación. Edítala.'],
            ]);
        }

        return Calificacion::create([
            'evaluacion_id' => $evaluacion->id,
            'matricula_id'  => $matricula->id,
            'nota'          => $nota,
            'comentario'    => $comentario,
        ]);
    }
}