<?php

namespace App\Listeners;

use App\Events\MatriculaConfirmada;
use App\Services\Odoo\OdooSyncService;
use Illuminate\Contracts\Queue\ShouldQueue;

class SincronizarMatriculaConOdoo implements ShouldQueue
{
    public int $tries = 5;

    public function __construct(private OdooSyncService $odooSync) {}

    public function backoff(): array { return [30, 120, 600]; }

    public function handle(MatriculaConfirmada $evento): void
    {
        if (! config('odoo.enabled')) {
            return;                                   // ampliación apagada: no hace nada
        }
        $this->odooSync->sincronizarMatricula($evento->matricula);
    }
}
