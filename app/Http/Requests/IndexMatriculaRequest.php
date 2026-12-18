<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IndexMatriculaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'alumno_id'  => ['sometimes', 'integer'],
            'grupo_id'   => ['sometimes', 'integer'],
            'periodo_id' => ['sometimes', 'integer'],
            'estado'     => ['sometimes', Rule::in(['confirmada', 'baja'])],
            'q'          => ['sometimes', 'string', 'max:100'],
            // Ampliación Odoo
            'estado_sincronizacion' => ['sometimes', Rule::in(['no_sincronizada', 'pendiente', 'sincronizada', 'error'])],
            'page'       => ['sometimes', 'integer', 'min:1'],
        ];
    }
}