<?php

declare(strict_types=1);

namespace App\Modules\Categorias\Domain\Repositories;

use App\Modules\Categorias\Domain\Entities\Categoria;
use Illuminate\Database\Eloquent\Collection;

/**
 * Interface do repositório de Categorias
 *
 * Define o contrato para operações de persistência de categorias
 *
 * @author L. Palharês Rosa <lucianopalharesrosa@hotmail.com>
 */
interface CategoriaRepositoryInterface
{
    /**
     * Lista todas as categorias
     */
    public function findAll(): Collection;

    /**
     * Busca uma categoria por ID
     *
     * @param  string  $id  UUID da categoria
     */
    public function findById(string $id): ?Categoria;

    /**
     * Cria uma nova categoria
     *
     * @param  array  $data  Dados da categoria
     */
    public function create(array $data): Categoria;

    /**
     * Atualiza uma categoria existente
     *
     * @param  Categoria  $categoria  Instância da categoria
     * @param  array  $data  Dados a atualizar
     */
    public function update(Categoria $categoria, array $data): Categoria;

    /**
     * Remove uma categoria
     *
     * @param  Categoria  $categoria  Instância da categoria
     */
    public function delete(Categoria $categoria): bool;
}
