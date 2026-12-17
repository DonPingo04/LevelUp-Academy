<?php

namespace App\Http\Controllers;

use App\Http\Requests\CalificacionRequest;
use App\Http\Requests\IndexCalificacionRequest;
use App\Http\Resources\CalificacionResource;
use App\Models\Calificacion;
use App\Models\Evaluacion;
use App\Models\Matricula;
use App\Services\CalificacionService;
use Illuminate\Support\Facades\Gate;

class CalificacionController extends Controller
{
    public function __construct(private CalificacionService $service) {}

    // GET /api/calificaciones: alumnado y familia solo ven las publicadas (lo hace el scope)
    public function index(IndexCalificacionRequest $request)
    {
        Gate::authorize('viewAny', Calificacion::class);

        $f = $request->validated();

        $notas = Calificacion::visiblesPara($request->user())
            ->with(['evaluacion', 'matricula.alumno.usuario'])
            ->when($f['evaluacion_id'] ?? null, fn ($q, $v) => $q->where('evaluacion_id', $v))
            ->when($f['matricula_id'] ?? null, fn ($q, $v) => $q->where('matricula_id', $v))
            ->when($f['alumno_id'] ?? null, fn ($q, $v) => $q->whereHas('matricula', fn ($m) => $m->where('alumno_id', $v)))
            ->latest('id')
            ->paginate(25);

        return CalificacionResource::collection($notas);
    }

    // POST /api/calificaciones: solo el profesor del grupo de la evaluación
    public function store(CalificacionRequest $request)
    {
        $datos = $request->validated();

        $evaluacion = Evaluacion::with('grupo')->findOrFail($datos['evaluacion_id']);
        Gate::authorize('create', [Calificacion::class, $evaluacion]);

        $matricula = Matricula::findOrFail($datos['matricula_id']);

        $calificacion = $this->service->poner($evaluacion, $matricula, (float) $datos['nota'], $datos['comentario'] ?? null);

        return (new CalificacionResource($calificacion->load(['evaluacion', 'matricula.alumno.usuario'])))
            ->response()->setStatusCode(201);
    }

    // PUT /api/calificaciones/{calificacion}: corregir una nota (solo el profesor del grupo)
    public function update(CalificacionRequest $request, Calificacion $calificacion): CalificacionResource
    {
        Gate::authorize('update', $calificacion);

        $calificacion->update($request->validated());

        return new CalificacionResource($calificacion->load(['evaluacion', 'matricula.alumno.usuario']));
    }
}