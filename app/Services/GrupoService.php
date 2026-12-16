<?php

namespace App\Services;

use App\Models\Grupo;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GrupoService
{
    public function getAllGrupos(): LengthAwarePaginator
    {
        return Grupo::query()->orderBy('id')->paginate(10);
    }

    public function getGrupoById(int $id): ?Grupo
    {
        return Grupo::find($id);
    }

    public function createGrupo(array $data)
    {
        return Grupo::create($data);
    }

    public function updateGrupo(int $id, array $data)
    {
        $grupo = Grupo::find($id);
        if ($grupo) {
            $grupo->update($data);

            return $grupo;
        }

        return null;
    }

    public function deleteGrupo(int $id)
    {
        $grupo = Grupo::find($id);
        if ($grupo) {
            $grupo->delete();

            return true;
        }

        return false;
    }
}
