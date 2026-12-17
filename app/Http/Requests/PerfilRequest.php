<?php

namespace App\Http\Requests;

use App\Enum\Rol;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// PATCH /api/usuario: lista blanca corta. Todo lo demás se rechaza con 422.
class PerfilRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $usuario = $this->user();

        return [
            'telefono' => ['sometimes', 'nullable', 'string', 'max:30'],
            // Solo el alumno puede no tener email
            'email'    => ['sometimes', $usuario->rol === Rol::ALUMNO ? 'nullable' : 'required',
                           'email', 'max:255', Rule::unique('usuarios', 'email')->ignore($usuario->id)],

            'rol'                 => ['prohibited'],
            'activo'              => ['prohibited'],
            'nombre'              => ['prohibited'],
            'apellidos'           => ['prohibited'],
            'username'            => ['prohibited'],
            'tipo_documento'      => ['prohibited'],
            'documento_identidad' => ['prohibited'],
            'fecha_nacimiento'    => ['prohibited'],
        ];
    }
}