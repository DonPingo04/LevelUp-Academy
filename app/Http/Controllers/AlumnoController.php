<?php

namespace App\Http\Controllers;

use App\Http\Requests\AlumnoRequest;
use App\Http\Resources\AlumnoResource;
use App\Models\Alumno;
use App\Models\Familiar;
use App\Services\AlumnoService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class AlumnoController extends Controller
{
    public function __construct(private AlumnoService $service) {}

    // GET /api/alumnos: cada rol recibe solo lo suyo (scope visiblesPara)
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Alumno::class);

        $f = $request->validate([
            'nombre'    => ['sometimes', 'string', 'max:100'],
            'apellidos' => ['sometimes', 'string', 'max:150'],
            'activo'    => ['sometimes', 'boolean'],
        ]);

        $alumnos = Alumno::visiblesPara($request->user())
            ->with('usuario')
            ->when($f['nombre'] ?? null, fn ($q, $v) => $q->whereHas('usuario', fn ($u) => $u->where('nombre', 'ilike', "%{$v}%")))
            ->when($f['apellidos'] ?? null, fn ($q, $v) => $q->whereHas('usuario', fn ($u) => $u->where('apellidos', 'ilike', "%{$v}%")))
            ->when(array_key_exists('activo', $f), fn ($q) => $q->whereHas('usuario', fn ($u) => $u->where('activo', $request->boolean('activo'))))
            ->orderBy('id')
            ->paginate(25);

        return AlumnoResource::collection($alumnos);
    }

    // GET /api/alumnos/{alumno}
    public function show(Alumno $alumno): AlumnoResource
    {
        Gate::authorize('view', $alumno);

        return new AlumnoResource($alumno->load('usuario'));
    }

    // POST /api/alumnos: crea usuario y perfil en una sola transacción
    public function store(AlumnoRequest $request)
    {
        Gate::authorize('create', Alumno::class);

        $alumno = $this->service->crear($request->validated());

        return (new AlumnoResource($alumno))->response()->setStatusCode(201);
    }

    // PUT /api/alumnos/{alumno}: también sirve para reactivar (activo = true)
    public function update(AlumnoRequest $request, Alumno $alumno): AlumnoResource
    {
        Gate::authorize('update', $alumno);

        return new AlumnoResource($this->service->actualizar($alumno, $request->validated()));
    }

    // DELETE /api/alumnos/{alumno}: baja lógica, no se borra nada
    public function destroy(Alumno $alumno): Response
    {
        Gate::authorize('delete', $alumno);

        $this->service->darDeBaja($alumno);

        return response()->noContent();
    }

    // GET /api/alumnos/{alumno}/familiares
    public function familiares(Alumno $alumno)
    {
        Gate::authorize('verFamiliares', $alumno);

        $datos = $alumno->familiares()->with('usuario')->get()->map(fn (Familiar $f) => [
            'familiar_id'        => $f->id,
            'nombre'             => $f->usuario?->nombre,
            'apellidos'          => $f->usuario?->apellidos,
            'parentesco'         => $f->pivot->parentesco,
            'autoriza_acceso'    => (bool) $f->pivot->autoriza_acceso,
            'fecha_autorizacion' => $f->pivot->fecha_autorizacion?->toDateString(),
        ]);

        return response()->json(['data' => $datos]);
    }

    // PUT /api/alumnos/{alumno}/familiares/{familiar}/autorizacion
    // Solo el propio alumno y solo si es mayor de edad (lo decide la Policy). Secretaría NO.
    public function autorizar(Request $request, Alumno $alumno, Familiar $familiar)
    {
        Gate::authorize('autorizarFamilia', $alumno);

        $datos = $request->validate(['autoriza_acceso' => ['required', 'boolean']]);

        $vinculado = $alumno->familiares()->where('familiares.id', $familiar->id)->exists();
        abort_unless($vinculado, 404, 'Ese familiar no está vinculado al alumno.');

        $alumno->familiares()->updateExistingPivot($familiar->id, [
            'autoriza_acceso'    => $datos['autoriza_acceso'],
            'fecha_autorizacion' => now()->toDateString(),   // rastro RGPD: fecha del último cambio
        ]);

        return response()->json(['data' => [
            'familiar_id'     => $familiar->id,
            'autoriza_acceso' => (bool) $datos['autoriza_acceso'],
        ]]);
    }
}