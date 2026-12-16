<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use App\Rol;

class Grupo extends Model
{
    use HasFactory;

    protected $table = 'grupos';

    protected $fillable = [
        'curso_id',
        'periodo_id',
        'nivel',
        'profesor_id',
        'nombre',
        'capacidad',
        'activo'
    ];

    protected function casts(): array
    {
        return [
            'capacidad' => 'integer',
            'activo'    => 'boolean',
        ];
    }

    public function profesor()
    {
        return $this->belongsTo(Profesor::class, 'profesor_id');
    }

    public function curso()
    {
        return $this->belongsTo(Curso::class, 'curso_id');
    }

    public function periodo()
    {
        return $this->belongsTo(Periodo::class, 'periodo_id');
    }

    public function matriculas()
    {
        return $this->hasMany(Matricula::class);
    }

    public function sesiones()
    {
        return $this->hasMany(Sesion::class);
    }

    public function franjasHorarias() 
    {
        return $this->hasMany(FranjaHoraria::class);
    }

    public function scopeDeProfesor($query, $profesorId)
    {
        return $query->where('profesor_id', $profesorId);
    }

    // Secretaría ve todos; el profesor, solo los suyos
    public function scopeVisiblesPara(Builder $q, Usuario $u): Builder
    {
        return match ($u->rol) {
            Rol::SECRETARIA => $q,
            Rol::PROFESOR   => $u->profesor
                ? $q->where('profesor_id', $u->profesor->id)
                : $q->whereRaw('1 = 0'),
            default         => $q->whereRaw('1 = 0'),
        };
    }
}