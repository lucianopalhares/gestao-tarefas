<?php

declare(strict_types=1);

namespace App\Modules\Categorias\Infrastructure\Repositories;

use App\Modules\Categorias\Domain\Entities\Categoria;
use App\Modules\Categorias\Domain\Repositories\CategoriaRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

/**
 * @author L. Palharês Rosa <lucianopalharesrosa@hotmail.com>
 */
class EloquentCategoriaRepository implements CategoriaRepositoryInterface
{
    /**
     * Busca todas as categorias
     */
    public function findAll(): Collection
    {
        return Categoria::all();
    }

    /**
     * Busca uma categoria por ID
     */
    public function findById(string $id): ?Categoria
    {
        return Categoria::find($id);
    }

    /**
     * Cria uma nova categoria
     */
    public function create(array $data): Categoria
    {
        return Categoria::create($data);
    }

    /**
     * Atualiza uma categoria existente
     */
    public function update(Categoria $categoria, array $data): Categoria
    {
        $categoria->update($data);

        return $categoria->fresh();
    }

    /**
     * Remove uma categoria
     */
    public function delete(Categoria $categoria): bool
    {
        return $categoria->delete();
    }
}
