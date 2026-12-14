<?php

namespace App;

enum TipoAsistencia : string
{
    case PRESENTE           = 'presente';
    case FALTA              = 'falta';
    case JUSTIFICADA        = 'justificada';
    case RETRASO            = 'retraso';
}