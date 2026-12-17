<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMatriculaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'alumno_id'    => ['required', 'integer', 'exists:alumnos,id'],
            'grupo_ids'    => ['required', 'array', 'min:1', 'max:8'],   // uno por curso, como mucho 8 cursos
            'grupo_ids.*'  => ['integer', 'distinct', 'exists:grupos,id'],
            // Ampliación Odoo: opcional. Debe ser un vínculo de ESTE alumno (lo comprueba el servicio)
            'pagador_id'   => ['nullable', 'integer', 'exists:alumno_familiar,id'],
        ];
    }
}