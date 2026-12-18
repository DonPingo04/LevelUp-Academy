<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AlumnoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;   // la autorización real la hace la Policy en el controlador
    }

    public function rules(): array
    {
        $esAlta    = $this->isMethod('post');
        $alumno    = $this->route('alumno');          // null en el alta
        $usuarioId = $alumno?->usuario_id;
        $req       = $esAlta ? 'required' : 'sometimes';

        return [
            'nombre'    => [$req, 'string', 'max:100'],
            'apellidos' => [$req, 'string', 'max:150'],
            'username'  => [
                $req,
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('usuarios', 'username')->ignore($usuarioId)
            ],
            // La contraseña solo se fija al crear; después, por sus endpoints propios
            'password'  => $esAlta ? ['required', 'string', 'min:8'] : ['prohibited'],
            'email'     => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('usuarios', 'email')->ignore($usuarioId)
            ],
            'telefono'  => ['nullable', 'string', 'max:30'],

            'tipo_documento' => ['nullable', Rule::in(['DNI', 'NIE', 'PASAPORTE']), 'required_with:documento_identidad'],
            'documento_identidad' => [
                'nullable',
                'string',
                'max:30',
                'required_with:tipo_documento',
                Rule::unique('usuarios', 'documento_identidad')->ignore($usuarioId),
                function ($atributo, $valor, $fallo) {
                    if ($valor && $this->input('tipo_documento') === 'DNI' && ! $this->dniValido($valor)) {
                        $fallo('La letra del DNI no es correcta.');
                    }
                },
            ],

            'fecha_nacimiento' => [$req, 'date', 'before_or_equal:today'],
            'activo'           => ['sometimes', 'boolean'],       // para reactivar

            // Vínculo opcional con un familiar al crear
            'familiar_id' => $esAlta ? ['nullable', 'integer', 'exists:familiares,id'] : ['prohibited'],
            'parentesco'  => ['nullable', 'string', 'max:50'],

            // Nunca se aceptan desde un formulario
            'rol'        => ['prohibited'],
            'usuario_id' => ['prohibited'],
        ];
    }

    private function dniValido(string $dni): bool
    {
        $dni = strtoupper(trim($dni));

        if (! preg_match('/^\d{8}[A-Z]$/', $dni)) {
            return false;
        }

        return $dni[8] === substr('TRWAGMYFPDXBNJZSQVHLCKE', ((int) substr($dni, 0, 8)) % 23, 1);
    }
}
