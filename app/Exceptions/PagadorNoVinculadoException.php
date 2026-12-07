<?php

namespace App\Exceptions;

class PagadorNoVinculadoException extends \Exception
{
    public function render($request)
    {
        return response()->json([
            'message' => 'El pagador no está vinculado al alumno.',
        ], 422);
    }
}
