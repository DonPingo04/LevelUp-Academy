<?php

namespace App\Exceptions;

class GrupoNoDisponibleException extends \Exception
{
    public function render($request)
    {
        return response()->json([
            'message' => 'El grupo no está disponible para la matrícula.',
        ], 422);
    }
}
