<?php

namespace App\Models;

use App\Rol;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumno extends Model
{
    use HasFactory;

    protected $table = 'alumnos';

    // odoo_partner_id vive en 'familiares', no aquí
    protected $fillable = ['usuario_id', 'fecha_nacimiento'];

    protected function casts(): array
    {
        return ['fecha_nacimiento' => 'date'];
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function matriculas()
    {
        return $this->hasMany(Matricula::class);
    }

    public function familiares()
    {
        return $this->belongsToMany(Familiar::class, 'alumno_familiar', 'alumno_id', 'familiar_id')
            ->using(AlumnoFamiliar::class)
            ->withPivot('id', 'parentesco', 'autoriza_acceso', 'fecha_autorizacion');
    }

    // La edad se calcula SIEMPRE en el servidor
    public function esMayorDeEdad(): bool
    {
        return $this->fecha_nacimiento->age >= 18;
    }

    /** La regla de la familia: vinculado, y menor de edad o mayor con autorización. */
    public function scopeVisiblesParaFamiliar(Builder $q, Familiar $familiar): Builder
    {
        return $q
            ->whereHas('familiares', fn ($v) => $v->where('familiares.id', $familiar->id))
            ->where(function ($w) use ($familiar) {
                $w->where('fecha_nacimiento', '>', now()->subYears(18)->toDateString())
                    ->orWhereHas('familiares', fn ($v) => $v
                        ->where('familiares.id', $familiar->id)
                        ->where('alumno_familiar.autoriza_acceso', true));
            });
    }

    /** Listado de alumnos según el rol (la Policy no filtra filas). */
    public function scopeVisiblesPara(Builder $q, Usuario $u): Builder
    {
        return match ($u->rol) {
            Rol::SECRETARIA => $q,
            Rol::PROFESOR   => $u->profesor
                ? $q->whereHas('matriculas', fn ($m) => $m
                    ->where('estado', 'confirmada')
                    ->whereHas('grupo', fn ($g) => $g->where('profesor_id', $u->profesor->id)))
                : $q->whereRaw('1 = 0'),
            Rol::ALUMNO     => $u->alumno
                ? $q->where('id', $u->alumno->id)
                : $q->whereRaw('1 = 0'),
            Rol::FAMILIAR   => $u->familiar
                ? $q->visiblesParaFamiliar($u->familiar)
                : $q->whereRaw('1 = 0'),
            default         => $q->whereRaw('1 = 0'),
        };
    }
}