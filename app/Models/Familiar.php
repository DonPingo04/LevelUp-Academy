<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Familiar extends Model
{
    use HasFactory;

    protected $table = 'familiares';

    protected $fillable = [
        'usuario_id',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function alumnos()
    {
        return $this->belongsToMany(Alumno::class, 'alumno_familiar', 'familiar_id', 'alumno_id')
                    ->using(AlumnoFamiliar::class)
                    ->withPivot('parentesco', 'autoriza_acceso', 'fecha_acceso');
    }

    public function vinculos()
    {
        return $this->hasMany(AlumnoFamiliar::class, 'familiar_id');
    }
}
