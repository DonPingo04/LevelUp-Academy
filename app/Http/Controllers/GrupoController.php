<?php

namespace App\Http\Controllers;

use App\Http\Requests\GrupoRequest;
use App\Http\Resources\GrupoResource;
use App\Models\Grupo;
use App\Models\Profesor;
use App\Services\SesionService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class GrupoController extends Controller
{
    public function __construct(private SesionService $sesiones) {}

    // GET /api/grupos: con plazas libres. Secretaría todos, el profesor solo los suyos.
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Grupo::class);

        $f = $request->validate([
            'curso_id'    => ['sometimes', 'integer'],
            'periodo_id'  => ['sometimes', 'integer'],
            'profesor_id' => ['sometimes', 'integer'],
            'nivel'       => ['sometimes', 'in:ESO,BACHILLERATO,FP_MEDIO,FP_SUPERIOR'],
            'activo'      => ['sometimes', 'boolean'],
        ]);

        $grupos = Grupo::visiblesPara($request->user())
            ->with(['curso', 'periodo', 'profesor.usuario'])
            ->withCount(['matriculas as matriculas_confirmadas' => fn ($q) => $q->where('estado', 'confirmada')])
            ->when($f['curso_id'] ?? null, fn ($q, $v) => $q->where('curso_id', $v))
            ->when($f['periodo_id'] ?? null, fn ($q, $v) => $q->where('periodo_id', $v))
            ->when($f['profesor_id'] ?? null, fn ($q, $v) => $q->where('profesor_id', $v))
            ->when($f['nivel'] ?? null, fn ($q, $v) => $q->where('nivel', $v))
            ->when(array_key_exists('activo', $f), fn ($q) => $q->where('activo', $request->boolean('activo')))
            ->orderBy('curso_id')->orderBy('nombre')
            ->paginate(25);

        return GrupoResource::collection($grupos);
    }

    public function show(Grupo $grupo): GrupoResource
    {
        Gate::authorize('view', $grupo);

        return new GrupoResource($grupo->load(['curso', 'periodo', 'profesor.usuario']));
    }

    public function store(GrupoRequest $request)
    {
        Gate::authorize('create', Grupo::class);

        $grupo = Grupo::create($request->validated());

        return (new GrupoResource($grupo->load(['curso', 'periodo', 'profesor.usuario'])))
            ->response()->setStatusCode(201);
    }

    public function update(GrupoRequest $request, Grupo $grupo): GrupoResource
    {
        Gate::authorize('update', $grupo);

        $grupo->update($request->validated());

        return new GrupoResource($grupo->load(['curso', 'periodo', 'profesor.usuario']));
    }

    // Baja lógica; 409 si tiene matrículas confirmadas
    public function destroy(Grupo $grupo): Response
    {
        Gate::authorize('delete', $grupo);

        abort_if(
            $grupo->matriculas()->where('estado', 'confirmada')->exists(),
            409,
            'El grupo tiene matrículas confirmadas.'
        );

        $grupo->update(['activo' => false]);

        return response()->noContent();
    }

    // PATCH /api/grupos/{grupo}/profesor
    public function reasignarProfesor(Request $request, Grupo $grupo): GrupoResource
    {
        Gate::authorize('reasignarProfesor', $grupo);

        $datos = $request->validate(['profesor_id' => ['required', 'integer', 'exists:profesores,id']]);

        $profesor = Profesor::with('usuario')->findOrFail($datos['profesor_id']);
        abort_unless($profesor->usuario?->activo, 422, 'El profesor está dado de baja.');

        $grupo->update(['profesor_id' => $profesor->id]);

        return new GrupoResource($grupo->load(['curso', 'periodo', 'profesor.usuario']));
    }

    // POST /api/grupos/{grupo}/generar-sesiones: no duplica si se pulsa dos veces
    public function generarSesiones(Grupo $grupo)
    {
        Gate::authorize('gestionarHorario', $grupo);

        $creadas = $this->sesiones->generar($grupo);

        return response()->json(['data' => ['sesiones_creadas' => $creadas]]);
    }
}