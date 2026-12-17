<?php

namespace App\Http\Resources;

use App\Enum\Rol;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AlumnoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $usuario      = $this->usuario;
        $esSecretaria = $request->user()?->rol === Rol::SECRETARIA;
        $esListado    = $request->routeIs('alumnos.index');

        return [
            'id'        => $this->id,
            'nombre'    => $usuario?->nombre,
            'apellidos' => $usuario?->apellidos,
            'activo'    => $usuario?->activo,
            'edad'      => $this->fecha_nacimiento?->age,       // se calcula en el servidor

            'cursos' => $this->whenLoaded('matriculas', fn () => $this->matriculas
                ->map(fn ($m) => $m->grupo?->curso?->nombre)->filter()->values()),

            // Datos de contacto: solo secretaría (mínimo dato necesario)
            $this->mergeWhen($esSecretaria, [
                'username' => $usuario?->username,
                'email'    => $usuario?->email,
                'telefono' => $usuario?->telefono,
            ]),

            // Documento y fecha de nacimiento: solo secretaría y solo en la ficha, no en el listado
            $this->mergeWhen($esSecretaria && ! $esListado, [
                'fecha_nacimiento'    => $this->fecha_nacimiento?->toDateString(),
                'tipo_documento'      => $usuario?->tipo_documento,
                'documento_identidad' => $usuario?->documento_identidad,
            ]),
        ];
    }
}