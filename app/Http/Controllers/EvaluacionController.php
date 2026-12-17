<?php

namespace App\Http\Controllers;

use App\Events\EvaluacionPublicada;
use App\Models\Evaluacion;
use App\Models\Grupo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class EvaluacionController extends Controller
{
    // POST /api/evaluaciones: solo el profesor del grupo
    public function store(Request $request)
    {
        $datos = $request->validate([
            'grupo_id' => ['required', 'integer', 'exists:grupos,id'],
            'nombre'   => ['required', 'string', 'max:100'],
            'fecha'    => ['nullable', 'date'],
        ]);

        $grupo = Grupo::findOrFail($datos['grupo_id']);
        Gate::authorize('create', [Evaluacion::class, $grupo]);

        $evaluacion = Evaluacion::create($datos + ['publicada' => false]);

        return response()->json(['data' => $this->datos($evaluacion)], 201);
    }

    // POST /api/evaluaciones/{evaluacion}/publicar
    // A partir de aquí alumnado y familia ven las notas; el evento dispara el correo (ampliación)
    public function publicar(Evaluacion $evaluacion)
    {
        Gate::authorize('publicar', $evaluacion);

        if (! $evaluacion->publicada) {
            $evaluacion->update(['publicada' => true]);
            event(new EvaluacionPublicada($evaluacion));   // solo la primera vez
        }

        return response()->json(['data' => $this->datos($evaluacion)]);
    }

    private function datos(Evaluacion $e): array
    {
        return $e->only(['id', 'grupo_id', 'nombre', 'fecha', 'publicada']);
    }
}