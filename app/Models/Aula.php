<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Aula extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'capacidad', 'activo'];

    protected $casts = [
        'capacidad' => 'integer',
        'activo'    => 'boolean',
    ];

    public function sesiones(): HasMany
    {
        return $this->hasMany(Sesion::class);
    }

    public function franjasHorarias(): HasMany
    {
        return $this->hasMany(FranjaHoraria::class);
    }

    public function scopeActivas(Builder $query): Builder
    {
        return $query->where('activo', true);
    }
}