<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evaluacion extends Model
{
    use HasFactory;

    protected $fillable = [
        'grupo_id',
        'nombre',
        'fecha',
        'publicada'
    ];

    protected function casts(): array
    {
        return [
            'fecha'     => 'date',
            'publicada' => 'boolean',
        ];
    }

    public function notas()
    {
        return $this->hasMany(Calificacion::class);
    }
    
    public function grupo()
    {
        return $this->belongsTo(Grupo::class, 'grupo_id');
    }

    public function scopePublicadas($query)
    {
        return $query->where('publicada', true);
    }
}
