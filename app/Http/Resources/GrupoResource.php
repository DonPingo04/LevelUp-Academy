<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GrupoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        // En el listado viene de withCount; en show y store se calcula aquí
        $confirmadas = $this->matriculas_confirmadas
            ?? $this->matriculas()->where('estado', 'confirmada')->count();

        return [
            'id'                      => $this->id,
            'nombre'                  => $this->nombre,
            'nivel'                   => $this->nivel,
            'capacidad'               => $this->capacidad,
            'activo'                  => $this->activo,
            'matriculas_confirmadas'  => (int) $confirmadas,
            'plazas_libres'           => max(0, $this->capacidad - (int) $confirmadas),   // informativo: la comprobación real es la del POST

            'curso'    => $this->whenLoaded('curso', fn () => ['id' => $this->curso->id, 'nombre' => $this->curso->nombre]),
            'periodo'  => $this->whenLoaded('periodo', fn () => ['id' => $this->periodo->id, 'nombre' => $this->periodo->nombre]),
            'profesor' => $this->whenLoaded('profesor', fn () => [
                'id'     => $this->profesor->id,
                'nombre' => trim(($this->profesor->usuario?->nombre ?? '').' '.($this->profesor->usuario?->apellidos ?? '')),
            ]),
        ];
    }
}