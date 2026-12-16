<?php

namespace App\Services\Odoo;

use App\Models\Alumno;
use App\Models\Familiar;
use App\Models\Matricula;
use Illuminate\Database\Eloquent\Model;
use Obuchmann\OdooJsonRpc\Odoo\Request\Arguments\Domain;
use RuntimeException;

class OdooSyncService
{
    public function __construct(private OdooClient $odoo) {}

    public function sincronizarMatricula(Matricula $matricula): array
    {
        $resultado = $this->crearFactura($matricula);

        $matricula->update([
            'odoo_invoice_id' => $resultado['invoice_id'],
            'estado_sincronizacion' => true,
        ]);

        return $resultado;
    }

    /**
     * @return array{partner_id: int, invoice_id: int}
     */
    public function crearFactura(Matricula $matricula): array
    {
        $matricula->loadMissing(['pagador.usuario', 'grupo.curso']);

        $pagador = $matricula->pagador;
        $curso = $matricula->grupo?->curso;
        $usuario = $pagador?->usuario;

        if (! $pagador instanceof Alumno && ! $pagador instanceof Familiar) {
            throw new RuntimeException('La matrícula no tiene un pagador válido.');
        }

        if (! $curso || ! is_string($curso->nombre) || trim($curso->nombre) === '') {
            throw new RuntimeException('El grupo de la matrícula no tiene un curso con nombre.');
        }

        if (! $usuario) {
            throw new RuntimeException('El pagador no tiene un usuario asociado.');
        }

        $nombre = trim(implode(' ', array_filter([
            $usuario->nombre,
            $usuario->apellidos,
        ])));
        $email = $usuario->email;

        if ($nombre === '' || ! is_string($email) || trim($email) === '') {
            throw new RuntimeException('El pagador necesita nombre y correo para vincularse con Odoo.');
        }

        $partnerId = $this->obtenerOCrearContacto($pagador, $nombre, trim($email));
        $origenFactura = 'MATRICULA-'.$matricula->getKey();

        $facturasExistentes = $this->odoo->getRecords(
            'account.move',
            (new Domain)
                ->where('move_type', '=', 'out_invoice')
                ->where('partner_id', '=', $partnerId)
                ->where('invoice_origin', '=', $origenFactura),
            ['id'],
            2
        );

        if (count($facturasExistentes) > 1) {
            throw new RuntimeException("Odoo tiene más de una factura para {$origenFactura}.");
        }

        if (isset($facturasExistentes[0]['id'])) {
            $invoiceId = (int) $facturasExistentes[0]['id'];
        } else {
            $producto = $this->obtenerProducto($curso->nombre);
            $invoiceId = $this->odoo->createRecord('account.move', [
                'move_type' => 'out_invoice',
                'partner_id' => $partnerId,
                'invoice_date' => $matricula->fecha_matricula ?: now()->toDateString(),
                'invoice_origin' => $origenFactura,
                'invoice_line_ids' => [[
                    0,
                    0,
                    [
                        'product_id' => $producto['id'],
                        'name' => $curso->nombre,
                        'quantity' => 1,
                        'price_unit' => (float) $producto['list_price'],
                    ],
                ]],
            ]);
        }

        return [
            'partner_id' => $partnerId,
            'invoice_id' => $invoiceId,
        ];
    }

    private function obtenerOCrearContacto(Model $pagador, string $nombre, string $email): int
    {
        $partnerId = $pagador->getAttribute('odoo_partner_id');

        if (is_numeric($partnerId) && (int) $partnerId > 0) {
            $contactos = $this->odoo->getRecords(
                'res.partner',
                (new Domain)->where('id', '=', (int) $partnerId),
                ['id'],
                1
            );

            if (isset($contactos[0]['id'])) {
                return (int) $contactos[0]['id'];
            }
        }

        $contactos = $this->odoo->getRecords(
            'res.partner',
            (new Domain)->where('email', '=', $email),
            ['id'],
            2
        );

        if (count($contactos) > 1) {
            throw new RuntimeException("Odoo tiene varios contactos con el correo {$email}.");
        }

        if (isset($contactos[0]['id'])) {
            return (int) $contactos[0]['id'];
        }

        return $this->odoo->createRecord('res.partner', [
            'name' => $nombre,
            'email' => $email,
        ]);
    }

    /**
     * @return array{id: int, list_price: int|float|string}
     */
    private function obtenerProducto(string $nombreCurso): array
    {
        $productos = $this->odoo->getRecords(
            'product.product',
            (new Domain)->where('name', '=', trim($nombreCurso)),
            ['id', 'name', 'list_price'],
            2
        );

        if (count($productos) !== 1) {
            throw new RuntimeException(
                "Se esperaba un único producto de Odoo llamado «{$nombreCurso}»; se encontraron ".count($productos).'.'
            );
        }

        $producto = $productos[0];

        if (! isset($producto['id']) || ! isset($producto['list_price']) || ! is_numeric($producto['list_price'])) {
            throw new RuntimeException("El producto de Odoo «{$nombreCurso}» no tiene un precio válido.");
        }

        return [
            'id' => (int) $producto['id'],
            'list_price' => $producto['list_price'],
        ];
    }
}
