<?php

namespace App\Services;

use App\Enum\Rol;
use App\Models\Alumno;
use App\Models\Usuario;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use LogicException;

class AlumnoService
{
    public function getAllAlumnos(): LengthAwarePaginator
    {
        return Alumno::query()
            ->with('usuario')
            ->orderBy('id')
            ->paginate(15);
    }

    public function getAlumnoById(int $id): ?Alumno
    {
        return Alumno::query()
            ->with('usuario')
            ->find($id);
    }

    /**
     * @param array{
     *     nombre: string,
     *     apellidos: string,
     *     username: string,
     *     email: string,
     *     password: string,
     *     tipo_documento: string,
     *     documento_identidad: string,
     *     fecha_nacimiento: string,
     *     telefono?: string|null
     * } $data
     */
    public function createAlumno(array $data): Alumno
    {
        return DB::transaction(function () use ($data): Alumno {
            $usuario = Usuario::query()->create([
                'nombre' => $data['nombre'],
                'apellidos' => $data['apellidos'],
                'username' => $data['username'],
                'email' => $data['email'],
                'telefono' => $data['telefono'] ?? null,
                'password' => $data['password'],
                'rol' => Rol::ALUMNO,
                'tipo_documento' => $data['tipo_documento'],
                'documento_identidad' => $data['documento_identidad'],
            ]);

            $alumno = $usuario->alumnos()->create([
                'fecha_nacimiento' => $data['fecha_nacimiento'],
            ]);

            return $alumno->load('usuario');
        });
    }

    /**
     * @param array{
     *     nombre?: string,
     *     apellidos?: string,
     *     username?: string,
     *     email?: string,
     *     password?: string,
     *     tipo_documento?: string,
     *     documento_identidad?: string,
     *     telefono?: string|null,
     *     fecha_nacimiento?: string
     * } $data
     */
    public function updateAlumno(Alumno $alumno, array $data): Alumno
    {
        return DB::transaction(function () use ($alumno, $data): Alumno {
            $alumno->load('usuario');

            $usuarioFields = [
                'nombre',
                'apellidos',
                'username',
                'email',
                'password',
                'tipo_documento',
                'documento_identidad',
                'telefono',
            ];
            $usuarioData = array_intersect_key($data, array_flip($usuarioFields));

            if ($usuarioData !== []) {
                if ($alumno->usuario === null) {
                    throw new LogicException('El alumno no tiene un usuario asociado.');
                }

                $alumno->usuario->update($usuarioData);
            }

            if (array_key_exists('fecha_nacimiento', $data)) {
                $alumno->update([
                    'fecha_nacimiento' => $data['fecha_nacimiento'],
                ]);
            }

            return $alumno->load('usuario');
        });
    }

    public function deleteAlumno(Alumno $alumno): void
    {
        DB::transaction(function () use ($alumno): void {
            $alumno->load('usuario');
            $usuario = $alumno->usuario;

            $alumno->delete();
            $usuario?->delete();
        });
    }
}
