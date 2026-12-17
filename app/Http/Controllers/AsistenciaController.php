<?php

namespace App\Http\Controllers;

use App\Http\Requests\IndexAsistenciaRequest;
use App\Http\Requests\PasarListaRequest;
use App\Http\Resources\AsistenciaResource;
use App\Models\Asistencia;
use App\Models\Sesion;
use App\Services\AsistenciaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class AsistenciaController extends Controller
{
    public function __construct(private AsistenciaService $service) {}

    // GET /api/asistencias
    public function index(IndexAsistenciaRequest $request)
    {
        Gate::authorize('viewAny', Asistencia::class);

        $f = $request->validated();

        $asistencias = Asistencia::visiblesPara($request->user())
            ->with(['sesion', 'matricula.grupo.curso', 'matricula.alumno.usuario'])
            ->when($f['sesion_id'] ?? null, fn ($q, $v) => $q->where('sesion_id', $v))
            ->when($f['matricula_id'] ?? null, fn ($q, $v) => $q->where('matricula_id', $v))
            ->when($f['alumno_id'] ?? null, fn ($q, $v) => $q->whereHas('matricula', fn ($m) => $m->where('alumno_id', $v)))
            ->when($f['estado'] ?? null, fn ($q, $v) => $q->where('estado', $v))
            ->when($f['fecha'] ?? null, fn ($q, $v) => $q->whereHas('sesion', fn ($s) => $s->whereDate('fecha', $v)))
            ->latest('id')
            ->paginate(25);

        return AsistenciaResource::collection($asistencias);
    }

    // POST /api/sesiones/{sesion}/asistencias: pasa lista de toda la sesión de una vez
    public function pasarLista(PasarListaRequest $request, Sesion $sesion)
    {
        // Solo el profesor del grupo de esa sesión. Secretaría NO.
        Gate::authorize('pasarLista', [Asistencia::class, $sesion]);

        $asistencias = $this->service->pasarLista($sesion, $request->validated()['asistencias']);

        return AsistenciaResource::collection(
            $asistencias->load(['sesion', 'matricula.grupo.curso', 'matricula.alumno.usuario'])
        );
    }

    // PUT /api/asistencias/{asistencia}: corregir una falta (solo el profesor del grupo)
    public function update(Request $request, Asistencia $asistencia): AsistenciaResource
    {
        Gate::authorize('update', $asistencia);

        $datos = $request->validate([
            'estado'      => ['required', Rule::in(['presente', 'falta', 'justificada', 'retraso'])],
            'observacion' => ['nullable', 'string', 'max:500'],
        ]);

        $asistencia->update($datos);

        return new AsistenciaResource($asistencia->load(['sesion', 'matricula.grupo.curso', 'matricula.alumno.usuario']));
    }
}