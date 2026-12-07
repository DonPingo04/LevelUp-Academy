<?php

namespace App\Exceptions;

class MatriculaDuplicadaException extends \Exception
{
    public function render($request)
    {
        return response()->json([
            'message' => 'El alumno ya está matriculado en este grupo.',
        ], 409);
    }
}
