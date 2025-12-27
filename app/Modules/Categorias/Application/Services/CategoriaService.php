<?php

declare(strict_types=1);

namespace App\Modules\Categorias\Application\Services;

use App\Modules\Categorias\Application\DTOs\CreateCategoriaDTO;
use App\Modules\Categorias\Application\DTOs\UpdateCategoriaDTO;
use App\Modules\Categorias\Domain\Entities\Categoria;
use App\Modules\Categorias\Domain\Repositories\CategoriaRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;

/**
 * @author L. Palharês Rosa <lucianopalharesrosa@hotmail.com>
 */
class CategoriaService
{
    /**
     * @param  CategoriaRepositoryInterface  $repository  Repositório de categorias injetado via DI
     */
    public function __construct(
        private readonly CategoriaRepositoryInterface $repository
    ) {}

    /**
     * Lista todas as categorias do sistema
     *
     * @return Collection Coleção com todas as categorias
     */
    public function listarTodas(): Collection
    {
        return $this->repository->findAll();
    }

    /**
     * Busca uma categoria específica por seu ID
     *
     * @param  string  $id  UUID da categoria
     * @return Categoria|null Retorna a categoria encontrada ou null se não existir
     */
    public function buscarPorId(string $id): ?Categoria
    {
        return $this->repository->findById($id);
    }

    /**
     * Cria uma nova categoria no sistema
     *
     * @param  CreateCategoriaDTO  $dto  DTO contendo 'nome' e 'cor' da categoria
     * @return Categoria Categoria criada com UUID gerado automaticamente
     */
    public function criar(CreateCategoriaDTO $dto): Categoria
    {
        Log::info('Criando categoria', ['dados' => $dto->toArray()]);

        return $this->repository->create($dto->toArray());
    }

    /**
     * Atualiza uma categoria existente
     *
     * @param  string  $id  UUID da categoria a ser atualizada
     * @param  UpdateCategoriaDTO  $dto  DTO com campos a atualizar ('nome', 'cor')
     * @return Categoria|null Retorna a categoria atualizada ou null se não encontrada
     */
    public function atualizar(string $id, UpdateCategoriaDTO $dto): ?Categoria
    {
        $categoria = $this->buscarPorId($id);

        if (! $categoria) {
            return null;
        }

        Log::info('Atualizando categoria', ['id' => $id, 'dados' => $dto->toArray()]);

        return $this->repository->update($categoria, $dto->toArray());
    }

    /**
     * Remove uma categoria do sistema
     *
     * @param  string  $id  UUID da categoria a ser removida
     * @return bool Retorna true se removida com sucesso, false se não encontrada
     */
    public function remover(string $id): bool
    {
        $categoria = $this->buscarPorId($id);

        if (! $categoria) {
            return false;
        }

        Log::info('Removendo categoria', ['id' => $id]);

        return $this->repository->delete($categoria);
    }
}
