<?php

namespace Tests\Unit;

use App\Models\Curso;
use App\Models\Familiar;
use App\Models\Grupo;
use App\Models\Matricula;
use App\Models\Usuario;
use App\Services\Odoo\OdooClient;
use App\Services\Odoo\OdooSyncService;
use Mockery;
use Obuchmann\OdooJsonRpc\Odoo;
use RuntimeException;
use Tests\TestCase;

class OdooEnrollmentSyncTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_it_creates_a_contact_and_draft_invoice_from_the_course_product(): void
    {
        $client = Mockery::mock(OdooClient::class);
        $queries = [];
        $client->shouldReceive('getRecords')
            ->times(3)
            ->andReturnUsing(function ($model, $domain, $fields, $limit) use (&$queries): array {
                $queries[] = [$model, $domain->toArray(), $fields, $limit];

                return match (count($queries)) {
                    1 => [],
                    2 => [],
                    3 => [['id' => 41, 'list_price' => '125.50']],
                };
            });

        $client->shouldReceive('createRecord')
            ->ordered()
            ->once()
            ->with('res.partner', [
                'name' => 'Ana García',
                'email' => 'ana@example.test',
            ])
            ->andReturn(27);

        $client->shouldReceive('createRecord')
            ->ordered()
            ->once()
            ->with('account.move', Mockery::on(function (array $data): bool {
                return $data['move_type'] === 'out_invoice'
                    && $data['partner_id'] === 27
                    && $data['invoice_origin'] === 'MATRICULA-18'
                    && $data['invoice_line_ids'][0][2]['product_id'] === 41
                    && $data['invoice_line_ids'][0][2]['price_unit'] === 125.5;
            }))
            ->andReturn(93);

        $result = (new OdooSyncService($client))->crearFactura($this->matricula());

        $this->assertSame(['partner_id' => 27, 'invoice_id' => 93], $result);
        $this->assertSame('res.partner', $queries[0][0]);
        $this->assertSame([['email', '=', 'ana@example.test']], $queries[0][1]);
        $this->assertSame('account.move', $queries[1][0]);
        $this->assertSame('product.product', $queries[2][0]);
        $this->assertSame([['name', '=', 'Piano']], $queries[2][1]);
    }

    public function test_it_reuses_the_saved_contact_and_existing_invoice(): void
    {
        $client = Mockery::mock(OdooClient::class);
        $client->shouldReceive('getRecords')
            ->twice()
            ->andReturn(
                [['id' => 27]],
                [['id' => 93]]
            );
        $client->shouldNotReceive('createRecord');

        $result = (new OdooSyncService($client))->crearFactura($this->matricula(27));

        $this->assertSame(['partner_id' => 27, 'invoice_id' => 93], $result);
    }

    public function test_it_does_not_create_an_invoice_when_the_course_product_is_missing(): void
    {
        $client = Mockery::mock(OdooClient::class);
        $client->shouldReceive('getRecords')
            ->times(3)
            ->andReturn([], [], []);
        $client->shouldReceive('createRecord')
            ->once()
            ->with('res.partner', Mockery::type('array'))
            ->andReturn(27);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Se esperaba un único producto');

        (new OdooSyncService($client))->crearFactura($this->matricula());
    }

    public function test_odoo_client_passes_record_values_without_an_extra_array_layer(): void
    {
        $odoo = Mockery::mock(Odoo::class);
        $odoo->shouldReceive('create')
            ->once()
            ->with('res.partner', ['name' => 'Ana'])
            ->andReturn(27);

        $this->assertSame(27, (new OdooClient($odoo))->createRecord('res.partner', ['name' => 'Ana']));
    }

    private function matricula(?int $partnerId = null): Matricula
    {
        $usuario = new Usuario;
        $usuario->setAttribute('nombre', 'Ana');
        $usuario->setAttribute('apellidos', 'García');
        $usuario->setAttribute('email', 'ana@example.test');

        $familiar = new Familiar;
        $familiar->setAttribute('odoo_partner_id', $partnerId);
        $familiar->setRelation('usuario', $usuario);

        $curso = new Curso;
        $curso->setAttribute('nombre', 'Piano');

        $grupo = new Grupo;
        $grupo->setRelation('curso', $curso);

        $matricula = new Matricula;
        $matricula->setAttribute('id', 18);
        $matricula->setAttribute('fecha_matricula', '2026-12-03');
        $matricula->setRelation('pagador', $familiar);
        $matricula->setRelation('grupo', $grupo);

        return $matricula;
    }
}
