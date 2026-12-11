<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Calificacion extends Model
{
    use HasFactory;

    protected $fillable = [
        'evaluacion_id',
        'matricula_id',
        'nota',
        'comentario'
    ];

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
}
