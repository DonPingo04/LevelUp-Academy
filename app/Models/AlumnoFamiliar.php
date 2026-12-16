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

    protected function casts(): array
    {
        return [
            'autoriza_acceso'    => 'boolean',
            'fecha_autorizacion' => 'date',
        ];
    }

    public function alumno()
    {
        return $this->belongsTo(Alumno::class, 'alumno_id');
    }

    public function familiar()
    {
        return $this->belongsTo(Familiar::class, 'familiar_id');
    }

    public function scopeAutorizados($query)
    {
        return $query->where('autoriza_acceso', true);
    }
}
