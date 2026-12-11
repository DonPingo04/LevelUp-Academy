<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aula extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'capacidad',
        'activo'
    ];

    public function sesiones()
    {
        return $this->hasMany(Sesion::class);
    }

    public function franjas_horarias()
    {
        return $this->hasMany(FranjaHoraria::class);
    }

    public function scopeActivas($query)
    {
        return $query->where('activo', true);
    }

    public function scopeInactivas($query)
    {
        return $query->where('activo', false);
    }

    public function scopeDisponibles($query, $fecha, $hora_inicio, $hora_fin)
    {
        return $query->whereDoesntHave('sesiones', function ($query) use ($fecha, $hora_inicio, $hora_fin) {
            $query->where('fecha', $fecha)
                ->where(function ($query) use ($hora_inicio, $hora_fin) {
                    $query->whereBetween('hora_inicio', [$hora_inicio, $hora_fin])
                        ->orWhereBetween('hora_fin', [$hora_inicio, $hora_fin])
                        ->orWhere(function ($query) use ($hora_inicio, $hora_fin) {
                            $query->where('hora_inicio', '<=', $hora_inicio)
                                ->where('hora_fin', '>=', $hora_fin);
                        });
                });
        });
    }

    public function scopeNoDisponibles($query, $fecha, $hora_inicio, $hora_fin)
    {
        return $query->whereHas('sesiones', function ($query) use ($fecha, $hora_inicio, $hora_fin) {
            $query->where('fecha', $fecha)
                ->where(function ($query) use ($hora_inicio, $hora_fin) {
                    $query->whereBetween('hora_inicio', [$hora_inicio, $hora_fin])
                        ->orWhereBetween('hora_fin', [$hora_inicio, $hora_fin])
                        ->orWhere(function ($query) use ($hora_inicio, $hora_fin) {
                            $query->where('hora_inicio', '<=', $hora_inicio)
                                ->where('hora_fin', '>=', $hora_fin);
                        });
                });
        });
    }

    public function scopeDisponiblesParaFranja($query, $franjaHorariaId)
    {
        return $query->whereDoesntHave('franjas_horarias', function ($query) use ($franjaHorariaId) {
            $query->where('id', $franjaHorariaId);
        });
    }

    public function scopeNoDisponiblesParaFranja($query, $franjaHorariaId)
    {
        return $query->whereHas('franjas_horarias', function ($query) use ($franjaHorariaId) {
            $query->where('id', $franjaHorariaId);
        });
    }

    public function scopeDisponiblesParaSesion($query, $sesionId)
    {
        return $query->whereDoesntHave('sesiones', function ($query) use ($sesionId) {
            $query->where('id', $sesionId);
        });
    }
}
