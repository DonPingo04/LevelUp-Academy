<?php

namespace App\Events;

use App\Models\Evaluacion;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

// El núcleo solo avisa de que ocurrió. La ampliación de correo la escucha (si está activa).
class EvaluacionPublicada
{
    use Dispatchable, SerializesModels;

    public function __construct(public Evaluacion $evaluacion) {}
}