<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CalificacionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'nota'         => $this->nota,
            'comentario'   => $this->comentario,
            'matricula_id' => $this->matricula_id,
            'evaluacion'   => $this->whenLoaded('evaluacion', fn () => [
                'id'        => $this->evaluacion->id,
                'nombre'    => $this->evaluacion->nombre,
                'fecha'     => $this->evaluacion->fecha?->toDateString(),
                'publicada' => $this->evaluacion->publicada,
            ]),
            'alumno' => $this->whenLoaded('matricula', fn () => trim(
                ($this->matricula->alumno?->usuario?->nombre ?? '').' '.($this->matricula->alumno?->usuario?->apellidos ?? '')
            )),
        ];
    }
}