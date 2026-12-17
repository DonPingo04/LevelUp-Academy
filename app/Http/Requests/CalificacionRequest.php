<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CalificacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $esAlta = $this->isMethod('post');

        return [
            // Al corregir una nota no se puede cambiar de evaluación ni de matrícula
            'evaluacion_id' => $esAlta ? ['required', 'integer', 'exists:evaluaciones,id'] : ['prohibited'],
            'matricula_id'  => $esAlta ? ['required', 'integer', 'exists:matriculas,id'] : ['prohibited'],
            'nota'          => ['required', 'numeric', 'between:0,10'],
            'comentario'    => ['nullable', 'string', 'max:500'],
        ];
    }
}