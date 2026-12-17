<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AsistenciaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'estado'       => $this->estado,
            'observacion'  => $this->observacion,
            'matricula_id' => $this->matricula_id,
            'fecha'        => $this->whenLoaded('sesion', fn () => $this->sesion->fecha?->toDateString() ?? $this->sesion->fecha),
            'curso'        => $this->matricula?->grupo?->curso?->nombre,
            'grupo'        => $this->matricula?->grupo?->nombre,
            'alumno'       => $this->whenLoaded('matricula', fn () => trim(
                ($this->matricula->alumno?->usuario?->nombre ?? '').' '.($this->matricula->alumno?->usuario?->apellidos ?? '')
            )),
        ];
    }
}