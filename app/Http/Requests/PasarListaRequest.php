<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PasarListaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'asistencias'                => ['required', 'array', 'min:1', 'max:50'],
            'asistencias.*.matricula_id' => ['required', 'integer', 'distinct', 'exists:matriculas,id'],
            'asistencias.*.estado'       => ['required', Rule::in(['presente', 'falta', 'justificada', 'retraso'])],
            'asistencias.*.observacion'  => ['nullable', 'string', 'max:500'],
        ];
    }
}