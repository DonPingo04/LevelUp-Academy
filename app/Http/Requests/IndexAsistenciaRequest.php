<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IndexAsistenciaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;   // el control de acceso lo hacen la Policy y el scope visiblesPara()
    }

    public function rules(): array
    {
        return [
            'sesion_id'    => ['sometimes', 'integer'],
            'matricula_id' => ['sometimes', 'integer'],
            'alumno_id'    => ['sometimes', 'integer'],
            'fecha'        => ['sometimes', 'date'],
            'estado'       => ['sometimes', Rule::in(['presente', 'falta', 'justificada', 'retraso'])],
            'page'         => ['sometimes', 'integer', 'min:1'],
        ];
    }
}