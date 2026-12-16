<?php

namespace App\Enum;

enum Estado : string
{
    case ACTIVO         = 'activo';
    case INACTIVO       = 'inactivo';
    case CONFIRMADA     = 'confirmada';
    case NO_CONFIRMADA  =  'no_confirmada';
}