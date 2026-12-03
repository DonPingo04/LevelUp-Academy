<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Familiar;
use App\Models\Grupo;
use App\Models\Matricula;
use App\Services\MatriculaService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MatriculaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, MatriculaService $matriculaService)
    {
        $this->authorize('create', Matricula::class);

        $validated = $request->validate([
            'alumno_id' => ['required', 'integer', 'exists:alumnos,id'],
            'grupo_id' => ['required', 'integer', 'exists:grupos,id'],
            'pagador_type' => ['required', Rule::in(['Alumno', 'Familiar'])],
            'pagador_id' => [
                'required',
                'integer',
                Rule::when(
                    $request->input('pagador_type') === 'Familiar',
                    ['exists:familiares,id'],
                    [
                        'exists:alumnos,id',
                        Rule::in([(int) $request->input('alumno_id')]),
                    ]
                ),
            ],
        ]);

        $alumno = Alumno::findOrFail($validated['alumno_id']);
        $grupo = Grupo::findOrFail($validated['grupo_id']);
        $pagador = $validated['pagador_type'] === 'Familiar'
            ? Familiar::findOrFail($validated['pagador_id'])
            : Alumno::findOrFail($validated['pagador_id']);

        $matricula = $matriculaService->matricular($alumno, $grupo, $pagador);

        return response()->json([
            'success' => true,
            'data' => $matricula,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Matricula $matricula)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Matricula $matricula)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Matricula $matricula)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Matricula $matricula)
    {
        //
    }
}
