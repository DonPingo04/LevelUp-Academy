<?php

namespace App\Enum;

enum Rol: string
{
    case SECRETARIA = 'secretaria';
    case PROFESOR = 'profesor';
    case FAMILIAR = 'familiar';
    case ALUMNO = 'alumno';
}
