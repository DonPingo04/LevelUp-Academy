<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlumnoFamiliar extends Model
{
    protected $fillable = [
        'alumno_id',
        'familiar_id',
        'parentesco',
        'autoriza_acceso',
        'fecha_autorizacion',
    ];

    public function alumno()
    {
        return $this->belongsTo(Alumno::class, 'alumno_id');
    }

    public function familiar()
    {
        return $this->belongsTo(Familiar::class, 'familiar_id');
    }

    public function getFechaAutorizacionAttribute($value)
    {
        return $value ? \Carbon\Carbon::parse($value)->format('Y-m-d') : null;
    }

    public function setFechaAutorizacionAttribute($value)
    {
        $this->attributes['fecha_autorizacion'] = $value ? \Carbon\Carbon::parse($value)->format('Y-m-d') : null;
    }

    public function scopeAutorizados($query)
    {
        return $query->where('autoriza_acceso', true);
    }
}
