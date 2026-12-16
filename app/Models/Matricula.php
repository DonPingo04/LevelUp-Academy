<?php

namespace App\Models;

use App\Enum\Rol;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Override;

class Matricula extends Model
{
    use HasFactory;

    protected $table = 'matriculas';

    protected $fillable = [
        'alumno_id',
        'grupo_id',
        'pagador_id',
        'pagador_type',
        'fecha_matricula',
        'estado',
        'odoo_invoice_id',
        'estado_sincronizacion',
    ];

    #[Override]
    protected function casts()
    {
        return [
            'fecha_matricula' => 'date',
            'estado_sincronizacion' => 'boolean',
        ];
    }

    public function alumno()
    {
        return $this->belongsTo(Alumno::class, 'alumno_id');
    }

    public function grupo()
    {
        return $this->belongsTo(Grupo::class, 'grupo_id');
    }

    public function pagador()
    {
        return $this->morphTo();
    }

    public function asistencias()
    {
        return $this->hasMany(Asistencia::class);
    }

    public function scopeConfirmadas(Builder $query)
    {
        return $query->where('estado', 'CONFIRMADA');
    }

    public function scopeVisiblesPara(Builder $q, Usuario $u): Builder
    {
        return match ($u->rol) {
            Rol::SECRETARIA => $q,
            Rol::PROFESOR => $u->profesor
                ? $q->whereHas('grupo', fn ($g) => $g->where('profesor_id', $u->profesor->id))
                : $q->whereRaw('1 = 0'),
            Rol::ALUMNO => $u->alumno
                ? $q->where('alumno_id', $u->alumno->id)
                : $q->whereRaw('1 = 0'),
            Rol::FAMILIAR => $u->familiar
                ? $q->whereHas('alumno', fn ($a) => $a->visiblesParaFamiliar($u->familiar))
                : $q->whereRaw('1 = 0'),
            default => $q->whereRaw('1 = 0'),
        };
    }
}
