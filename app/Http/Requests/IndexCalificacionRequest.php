<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IndexCalificacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'evaluacion_id' => ['sometimes', 'integer'],
            'matricula_id'  => ['sometimes', 'integer'],
            'alumno_id'     => ['sometimes', 'integer'],
            'page'          => ['sometimes', 'integer', 'min:1'],
        ];
    }
}