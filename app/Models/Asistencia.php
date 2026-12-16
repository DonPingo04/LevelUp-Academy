<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Rol;

class Asistencia extends Model
{
    use HasFactory;

    protected $table = 'asistencias';

    protected $fillable = [
        'sesion_id',
        'matricula_id',
        'estado',
        'observacion'
    ];

    public function sesion()
    {
        return $this->belongsTo(Sesion::class, 'sesion_id');
    }

    public function matricula()
    {
        return $this->belongsTo(Matricula::class, 'matricula_id');
    }

    public function scopeVisiblesPara(Builder $q, Usuario $u): Builder
    {
        return match ($u->rol) {
            Rol::SECRETARIA => $q,
            Rol::PROFESOR   => $u->profesor
                ? $q->whereHas('matricula.grupo', fn ($g) => $g->where('profesor_id', $u->profesor->id))
                : $q->whereRaw('1 = 0'),
            Rol::ALUMNO     => $u->alumno
                ? $q->whereHas('matricula', fn ($m) => $m->where('alumno_id', $u->alumno->id))
                : $q->whereRaw('1 = 0'),
            // Reutiliza la regla de edad y autorización
            Rol::FAMILIAR   => $u->familiar
                ? $q->whereHas('matricula.alumno', fn ($a) => $a->visiblesParaFamiliar($u->familiar))
                : $q->whereRaw('1 = 0'),
            default         => $q->whereRaw('1 = 0'),
        };
    }
}