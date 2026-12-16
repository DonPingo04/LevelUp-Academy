<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Rol;

class Usuario extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'usuarios';

    protected $fillable = [
        'nombre',
        'apellidos',
        'username',
        'email',
        'telefono',
        'password',
        'tipo_documento',
        'documento_identidad',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'activo'   => 'boolean',
            'password' => 'hashed',
            'rol'      => Rol::class,   // sin este cast, los match() de las Policies nunca coinciden
        ];
    }

    public function alumnos()
    {
        return $this->hasOne(Alumno::class, 'usuario_id');
    }

    public function familiares()
    {
        return $this->hasOne(Familiar::class, 'usuario_id');
    }

    public function profesores()
    {
        return $this->hasOne(Profesor::class, 'usuario_id');
    }
}
