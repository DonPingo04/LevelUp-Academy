<?php

namespace App\Services;

use App\Models\Asistencia;
use App\Models\Matricula;
use App\Models\Sesion;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AsistenciaService
{
    /**
     * Pasa lista de toda una sesión. Todo o nada, y repetir la petición actualiza, no duplica.
     *
     * @param  array<int, array{matricula_id:int, estado:string, observacion?:?string}>  $filas
     */
    public function pasarLista(Sesion $sesion, array $filas): Collection
    {
        // Solo matrículas confirmadas DE ESTE grupo (la base de datos no lo garantiza)
        $validas = Matricula::where('grupo_id', $sesion->grupo_id)
            ->where('estado', 'confirmada')
            ->pluck('id');

        $recibidas = collect($filas)->pluck('matricula_id');

        if ($recibidas->diff($validas)->isNotEmpty()) {
            throw ValidationException::withMessages([
                'asistencias' => ['Hay matrículas que no son de este grupo o están dadas de baja.'],
            ]);
        }

        return DB::transaction(fn () => collect($filas)->map(fn (array $f) => Asistencia::updateOrCreate(
            ['sesion_id' => $sesion->id, 'matricula_id' => $f['matricula_id']],
            ['estado' => $f['estado'], 'observacion' => $f['observacion'] ?? null]
        ))->values());
    }
}