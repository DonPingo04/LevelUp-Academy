<?php

namespace App\Models;

use App\Enum\Rol;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Calificacion extends Model
{
    use HasFactory;

    protected $fillable = [
        'evaluacion_id',
        'matricula_id',
        'nota',
        'comentario',
    ];

    protected function casts(): array
    {
        return ['nota' => 'float'];
    }

    public function evalucion()
    {
        return $this->belongsTo(Evaluacion::class, 'evaluacion_id');
    }

    public function matricula()
    {
        return $this->belongsTo(Matricula::class, 'matricula_id');
    }

    public function getNotaAttribute($value)
    {
        return $value ? floatval($value) : null;
    }

    public function setNotaAttribute($value)
    {
        $this->attributes['nota'] = $value ? floatval($value) : null;
    }

    public function scopePorEvaluacion($query, $evaluacionId)
    {
        return $query->where('evaluacion_id', $evaluacionId);
    }

    public function scopePorMatricula($query, $matriculaId)
    {
        return $query->where('matricula_id', $matriculaId);
    }

    // Alumnado y familia solo ven notas publicadas; el profesor ve las de sus grupos
    public function scopeVisiblesPara(Builder $q, Usuario $u): Builder
    {
        $publicadas = fn ($e) => $e->where('publicada', true);

        return match ($u->rol) {
            Rol::SECRETARIA => $q,
            Rol::PROFESOR => $u->profesor
                ? $q->whereHas('matricula.grupo', fn ($g) => $g->where('profesor_id', $u->profesor->id))
                : $q->whereRaw('1 = 0'),
            Rol::ALUMNO => $u->alumno
                ? $q->whereHas('evaluacion', $publicadas)
                    ->whereHas('matricula', fn ($m) => $m->where('alumno_id', $u->alumno->id))
                : $q->whereRaw('1 = 0'),
            Rol::FAMILIAR => $u->familiar
                ? $q->whereHas('evaluacion', $publicadas)
                    ->whereHas('matricula.alumno', fn ($a) => $a->visiblesParaFamiliar($u->familiar))
                : $q->whereRaw('1 = 0'),
            default => $q->whereRaw('1 = 0'),
        };
    }
}
