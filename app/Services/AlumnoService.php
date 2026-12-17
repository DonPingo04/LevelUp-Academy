<?php

namespace App\Services;

use App\Enum\Rol;
use App\Models\Alumno;
use App\Models\Usuario;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class AlumnoService
{
    private const CAMPOS_USUARIO = [
        'nombre',
        'apellidos',
        'username',
        'email',
        'telefono',
        'tipo_documento',
        'documento_identidad'
    ];

    // Usuario y perfil en una sola transacción. El rol lo fija el servidor, nunca un formulario.
    public function crear(array $datos): Alumno
    {
        return DB::transaction(function () use ($datos) {
            $usuario = new Usuario(Arr::only($datos, [...self::CAMPOS_USUARIO, 'password']));
            $usuario->forceFill(['rol' => Rol::ALUMNO, 'activo' => true])->save();

            $alumno = Alumno::create([
                'usuario_id'       => $usuario->id,
                'fecha_nacimiento' => $datos['fecha_nacimiento'],
            ]);

            if (! empty($datos['familiar_id'])) {
                // En un mayor de edad, autoriza_acceso queda en falso hasta que él lo conceda
                $alumno->familiares()->attach($datos['familiar_id'], [
                    'parentesco'      => $datos['parentesco'] ?? null,
                    'autoriza_acceso' => false,
                ]);
            }

            return $alumno->load('usuario');
        });
    }

    public function actualizar(Alumno $alumno, array $datos): Alumno
    {
        return DB::transaction(function () use ($alumno, $datos) {
            $usuario = $alumno->usuario;
            $usuario->fill(Arr::only($datos, self::CAMPOS_USUARIO));   // sin password, sin rol

            if (array_key_exists('activo', $datos)) {
                $usuario->forceFill(['activo' => (bool) $datos['activo']]);
            }
            $usuario->save();

            if (isset($datos['fecha_nacimiento'])) {
                $alumno->update(['fecha_nacimiento' => $datos['fecha_nacimiento']]);
            }

            return $alumno->refresh()->load('usuario');
        });
    }

    // Baja lógica: se conservan matrículas, notas y asistencia
    public function darDeBaja(Alumno $alumno): void
    {
        $alumno->usuario->forceFill(['activo' => false])->save();
    }
}
