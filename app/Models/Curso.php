<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    use HasFactory;

    protected $table = 'cursos';

    protected $fillable = [
        'nombre',
        'descripcion',
        'activo'
    ];

    protected function casts(): array
    {
        return ['activo' => 'boolean'];
    }



    public function cursos()
    {
        return $this->hasMany(Grupo::class);
    }

    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }
}
