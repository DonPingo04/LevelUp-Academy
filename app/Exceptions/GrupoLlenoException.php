<?php

namespace App\Exceptions;

class GrupoLlenoException extends \Exception
{
    public function render($request)
    {
        return response()->json([
            'message' => 'El grupo está completo.',
        ], 409);
    }
}
