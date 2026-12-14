<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Matricula extends Model
{
    use HasFactory;

    protected $table = 'matriculas';

    protected $fillable = [
        'alumno_id',
        'grupo_id',
        'pagador_type',
        'pagador_id',
        'fecha_matricula',
        'estado',
        'odoo_invoice_id',
        'estado_sincronizacion',
    ];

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

    public function scopeActivas(Builder $query){
        return $query->where('estado', true);
    }
}
