<?php

namespace App\Listeners;

use App\Events\MatriculaConfirmada;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class EnviarCorreoMatricula
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(MatriculaConfirmada $event): void
    {
        //
    }
}
