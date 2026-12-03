<?php

namespace App\Services\Odoo;

use Obuchmann\OdooJsonRpc\Odoo;
use Obuchmann\OdooJsonRpc\Odoo\Request\Arguments\Domain;
use RuntimeException;

class OdooClient
{
    public function __construct(private Odoo $odoo) {}

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getRecords(string $model, ?Domain $domain = null, array $fields = [], int $limit = 0): array
    {
        return $this->odoo->searchRead(
            model: $model,
            domain: $domain,
            fields: $fields,
            limit: $limit
        );
    }

    /**
     * Create an Odoo record and return its database ID.
     */
    public function createRecord(string $model, array $data): int
    {
        $id = $this->odoo->create($model, $data);

        if (! is_int($id) || $id < 1) {
            throw new RuntimeException("Odoo did not return an ID when creating {$model}.");
        }

        return $id;
    }
}
