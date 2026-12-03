<?php

namespace App\Providers;

use App\Models\Alumno;
use App\Models\Asistencia;
use App\Models\Calificacion;
use App\Models\Familiar;
use App\Models\Matricula;
use App\Models\Usuario;
use App\Policies\AlumnoPolicy;
use App\Policies\AsistenciaPolicy;
use App\Policies\CalificacionPolicy;
use App\Policies\MatriculaPolicy;
use App\Policies\UsuarioPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('login', function (Request $request): Limit {
            $username = $request->input('username');
            $identifier = is_string($username) ? Str::transliterate(Str::lower($username)) : 'unknown';

            return Limit::perMinute(5)->by($identifier.'|'.$request->ip());
        });

        Relation::morphMap([
            'Alumno' => Alumno::class,
            'Familiar' => Familiar::class,
        ]);

        Gate::policy(Alumno::class, AlumnoPolicy::class);
        Gate::policy(Asistencia::class, AsistenciaPolicy::class);
        Gate::policy(Calificacion::class, CalificacionPolicy::class);
        Gate::policy(Usuario::class, UsuarioPolicy::class);
        Gate::policy(Matricula::class, MatriculaPolicy::class);
    }
}
