<?php

namespace App\Services;

use App\Models\Grupo;
use App\Models\Sesion;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\DB;

class SesionService
{
    /**
     * Genera las sesiones del periodo a partir de las franjas del grupo.
     * Es idempotente: pulsar dos veces el botón no duplica nada.
     * No gestiona festivos (queda fuera): secretaría borra las sesiones sueltas.
     *
     * @return int número de sesiones creadas
     */
    public function generar(Grupo $grupo): int
    {
        $periodo = $grupo->periodo;
        $creadas = 0;

        DB::transaction(function () use ($grupo, $periodo, &$creadas) {
            foreach ($grupo->franjasHorarias as $franja) {
                foreach (CarbonPeriod::create($periodo->fecha_inicio, $periodo->fecha_fin) as $dia) {
                    // dia_semana: 1 (lunes) a 7 (domingo), igual que dayOfWeekIso
                    if ($dia->dayOfWeekIso !== (int) $franja->dia_semana) {
                        continue;
                    }

                    $sesion = Sesion::firstOrCreate(
                        [
                            'grupo_id'    => $grupo->id,
                            'fecha'       => $dia->toDateString(),
                            'hora_inicio' => $franja->hora_inicio,
                        ],
                        [
                            'aula_id'  => $franja->aula_id,
                            'hora_fin' => $franja->hora_fin,
                        ]
                    );

                    if ($sesion->wasRecentlyCreated) {
                        $creadas++;
                    }
                }
            }
        });

        return $creadas;
    }
}
