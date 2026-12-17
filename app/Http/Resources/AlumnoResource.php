<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Gate;

class MatriculaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'estado'          => $this->estado,
            'fecha_matricula' => $this->fecha_matricula?->toDateString(),

            'alumno' => $this->whenLoaded('alumno', fn () => [
                'id'     => $this->alumno->id,
                'nombre' => trim(($this->alumno->usuario?->nombre ?? '').' '.($this->alumno->usuario?->apellidos ?? '')),
            ]),

            'grupo' => $this->whenLoaded('grupo', fn () => [
                'id'      => $this->grupo->id,
                'nombre'  => $this->grupo->nombre,
                'nivel'   => $this->grupo->nivel,
                'curso'   => $this->grupo->curso ? ['id' => $this->grupo->curso->id, 'nombre' => $this->grupo->curso->nombre] : null,
                'periodo' => $this->grupo->periodo?->nombre,
            ]),

            // Ampliación Odoo: solo secretaría y solo con Odoo activo.
            // Con Odoo apagado estos campos no existen en la respuesta.
            $this->mergeWhen(config('odoo.enabled') && Gate::allows('verFacturacion', $this->resource), [
                'facturacion' => [
                    'pagador_id'            => $this->pagador_id,
                    'odoo_invoice_id'       => $this->odoo_invoice_id,
                    'estado_sincronizacion' => $this->estado_sincronizacion,
                ],
            ]),
        ];
    }
}