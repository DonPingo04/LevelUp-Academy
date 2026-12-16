<?php

namespace App\Http\Controllers;

use App\Enum\Rol;
use App\Models\Alumno;
use App\Services\AlumnoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AlumnoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Alumno::class);

        $user = $request->user();

        $alumnos = match ($user->rol) {
            Rol::SECRETARIA => Alumno::with('usuario')->get(),
            Rol::PROFESOR => Alumno::with('usuario')->deProfesor($user->id)->get(),
            Rol::FAMILIAR => Alumno::with('usuario')->deFamiliar($user->id)->get(),
        };

        return response()->json([
            'success' => true,
            'data' => $alumnos,
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, AlumnoService $alumnoService): JsonResponse
    {
        $this->authorize('create', Alumno::class);

        $validated = $request->validate([
            'nombre' => 'required|string',
            'apellidos' => 'required|string',
            'username' => 'required|string|unique:usuarios,username',
            'email' => 'required|email|unique:usuarios,email',
            'telefono' => 'nullable|string',
            'password' => 'required|string|min:8',
            'tipo_documento' => 'required|string',
            'documento_identidad' => 'required|string',
            'fecha_nacimiento' => 'required|date|before:2017-01-01',
        ]);

        $alumno = $alumnoService->createAlumno($validated);

        return response()->json([
            'success' => true,
            'data' => $alumno,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Alumno $alumno): JsonResponse
    {
        $this->authorize('view', $alumno);

        $alumno->load('usuario');

        return response()->json([
            'success' => true,
            'data' => $alumno,
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        Request $request,
        Alumno $alumno,
        AlumnoService $alumnoService
    ): JsonResponse {
        $this->authorize('update', $alumno);

        $usernameRule = Rule::unique('usuarios', 'username');
        $emailRule = Rule::unique('usuarios', 'email');

        if ($alumno->usuario !== null) {
            $usernameRule->ignore($alumno->usuario);
            $emailRule->ignore($alumno->usuario);
        }

        $validated = $request->validate([
            'nombre' => ['sometimes', 'required', 'string'],
            'apellidos' => ['sometimes', 'required', 'string'],
            'username' => [
                'sometimes',
                'required',
                'string',
                $usernameRule,
            ],
            'email' => [
                'sometimes',
                'required',
                'email',
                $emailRule,
            ],
            'telefono' => ['sometimes', 'nullable', 'string'],
            'password' => ['sometimes', 'required', 'string', 'min:8'],
            'tipo_documento' => ['sometimes', 'required', 'string'],
            'documento_identidad' => ['sometimes', 'required', 'string'],
            'fecha_nacimiento' => ['sometimes', 'required', 'date', 'before:2017-01-01'],
        ]);

        $alumno = $alumnoService->updateAlumno($alumno, $validated);

        return response()->json([
            'success' => true,
            'data' => $alumno->load('usuario'),
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Alumno $alumno, AlumnoService $alumnoService): JsonResponse
    {
        $this->authorize('delete', $alumno);

        $alumnoService->deleteAlumno($alumno);

        return response()->json([
            'success' => true,
            'mensaje' => 'Alumno eliminado correctamente.',
        ]);
    }
}
