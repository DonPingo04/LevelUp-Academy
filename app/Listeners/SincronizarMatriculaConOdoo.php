<?php

namespace App\Listeners;

use App\Events\MatriculaConfirmada;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Services\Odoo\OdooSyncService;

class SincronizarMatriculaConOdoo implements ShouldQueue
{
    public int $tries = 5;

    public function backoff(): array { return [30, 120, 600]; }

    public function handle(MatriculaConfirmada $evento): void
    {
        if (! config('odoo.enabled')) {
            return;                                   // ampliación apagada: no hace nada
        }
        // llamar a OdooSyncService, guardar ids y estado_sincronizacion
        OdooSyncService::sincronizarMatricula($evento->matricula);
    }
}
