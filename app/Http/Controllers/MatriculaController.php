<?php

namespace App\Http\Controllers;

use App\Enum\Rol;
use App\Http\Requests\IndexMatriculaRequest;
use App\Http\Requests\StoreMatriculaRequest;
use App\Http\Resources\MatriculaResource;
use App\Models\Alumno;
use App\Models\AlumnoFamiliar;
use App\Models\Matricula;
use App\Services\MatriculaService;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class MatriculaController extends Controller
{
    public function __construct(private MatriculaService $service) {}

    // GET /api/matriculas
    public function index(IndexMatriculaRequest $request)
    {
        Gate::authorize('viewAny', Matricula::class);

        $f = $request->validated();
        $esSecretaria = $request->user()->rol === Rol::SECRETARIA;

        $matriculas = Matricula::visiblesPara($request->user())
            ->with(['alumno.usuario', 'grupo.curso', 'grupo.periodo'])
            ->where('estado', $f['estado'] ?? 'confirmada')
            ->when($f['alumno_id'] ?? null, fn ($q, $v) => $q->where('alumno_id', $v))
            ->when($f['grupo_id'] ?? null, fn ($q, $v) => $q->where('grupo_id', $v))
            ->when($f['periodo_id'] ?? null, fn ($q, $v) => $q->whereHas('grupo', fn ($g) => $g->where('periodo_id', $v)))
            ->when($f['q'] ?? null, fn ($q, $v) => $q->whereHas('alumno.usuario', fn ($u) => $u
                ->where('nombre', 'ilike', "%{$v}%")
                ->orWhere('apellidos', 'ilike', "%{$v}%")))
            // Filtro de la ampliación Odoo: solo secretaría
            ->when($esSecretaria ? ($f['estado_sincronizacion'] ?? null) : null,
                fn ($q, $v) => $q->where('estado_sincronizacion', $v))
            ->orderByDesc('fecha_matricula')->orderByDesc('id')
            ->paginate(25);

        return MatriculaResource::collection($matriculas);
    }

    // GET /api/matriculas/{matricula}
    public function show(Matricula $matricula): MatriculaResource
    {
        Gate::authorize('view', $matricula);

        return new MatriculaResource($matricula->load(['alumno.usuario', 'grupo.curso', 'grupo.periodo']));
    }

    // POST /api/matriculas: uno o varios grupos de golpe, todo o nada
    public function store(StoreMatriculaRequest $request)
    {
        Gate::authorize('create', Matricula::class);

        $datos = $request->validated();

        $alumno  = Alumno::findOrFail($datos['alumno_id']);
        $pagador = isset($datos['pagador_id']) ? AlumnoFamiliar::findOrFail($datos['pagador_id']) : null;

        // Las excepciones de negocio (grupo lleno, duplicada...) salen tal cual:
        // el manejador de excepciones las convierte en 409 o 422
        $matriculas = $this->service->matricularVarios($alumno, $datos['grupo_ids'], $pagador);

        return MatriculaResource::collection($matriculas->load(['alumno.usuario', 'grupo.curso', 'grupo.periodo']))
            ->response()->setStatusCode(201);
    }

    // DELETE /api/matriculas/{matricula}: baja lógica (estado = baja)
    public function destroy(Matricula $matricula): Response
    {
        Gate::authorize('delete', $matricula);

        $matricula->update(['estado' => 'baja']);

        return response()->noContent();
    }
}