<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UsuarioResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'        => $this->id,
            'nombre'    => $this->nombre,
            'apellidos' => $this->apellidos,
            'username'  => $this->username,
            'email'     => $this->email,
            'telefono'  => $this->telefono,
            'rol'       => $this->rol->value,
            // Identificador del perfil, para que Vue sepa qué alumno, profesor o familiar es
            'alumno_id'   => $this->alumno?->id,
            'profesor_id' => $this->profesor?->id,
            'familiar_id' => $this->familiar?->id,
        ];
    }
}