<?php

namespace App\Services;

use App\Models\Alumno;
use App\Models\Familiar;
use App\Models\Grupo;
use App\Models\Matricula;
use App\Services\Odoo\OdooSyncService;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

class MatriculaService
{
    public function __construct(private OdooSyncService $odooSyncService) {}

    public function matricular(Alumno $alumno, Grupo $grupo, Model $pagador): Matricula
    {
        if (! $pagador instanceof Alumno && ! $pagador instanceof Familiar) {
            throw new InvalidArgumentException('El pagador debe ser un alumno o un familiar.');
        }

        if ($pagador instanceof Alumno && $pagador->isNot($alumno)) {
            throw new InvalidArgumentException('Si el pagador es un alumno, debe ser el mismo alumno matriculado.');
        }

        $matricula = Matricula::create([
            'alumno_id' => $alumno->getKey(),
            'grupo_id' => $grupo->getKey(),
            'pagador_type' => $pagador->getMorphClass(),
            'pagador_id' => $pagador->getKey(),
            'fecha_matricula' => now()->toDateString(),
            'estado' => 'Confirmada',
            'estado_sincronizacion' => false,
        ]);

        $odooIds = $this->odooSyncService->crearFactura($matricula);

        $pagador->forceFill([
            'odoo_partner_id' => $odooIds['partner_id'],
        ])->save();

        $matricula->forceFill([
            'odoo_invoice_id' => (string) $odooIds['invoice_id'],
            'estado_sincronizacion' => true,
        ])->save();

        return $matricula->load(['alumno', 'grupo', 'pagador']);
    }
}
