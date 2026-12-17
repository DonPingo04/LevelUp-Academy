<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GrupoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $grupo = $this->route('grupo');   // null al crear
        $req   = $this->isMethod('post') ? 'required' : 'sometimes';

        return [
            'curso_id'    => [$req, 'integer', 'exists:cursos,id'],
            'periodo_id'  => [$req, 'integer', 'exists:periodos,id'],
            'profesor_id' => [$req, 'integer', 'exists:profesores,id'],
            'nivel'       => [$req, Rule::in(['ESO', 'BACHILLERATO', 'FP_MEDIO', 'FP_SUPERIOR'])],
            // Única por curso y periodo
            'nombre'      => [$req, 'string', 'max:50',
                Rule::unique('grupos', 'nombre')
                    ->where(fn ($q) => $q
                        ->where('curso_id', $this->input('curso_id', $grupo?->curso_id))
                        ->where('periodo_id', $this->input('periodo_id', $grupo?->periodo_id)))
                    ->ignore($grupo?->id),
            ],
            'capacidad'   => ['sometimes', 'integer', 'min:1', 'max:50'],
            'activo'      => ['sometimes', 'boolean'],
        ];
    }
}