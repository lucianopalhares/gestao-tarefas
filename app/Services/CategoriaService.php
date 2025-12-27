<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;

class CategoriaService
{
    /**
     * Lista todas as categorias do sistema
     *
     * @return Collection Coleção com todas as categorias
     */
    public function listarTodas(): Collection
    {
        return Categoria::all();
    }

    /**
     * Busca uma categoria específica por seu ID
     *
     * @param  string  $id  UUID da categoria
     * @return Categoria|null Retorna a categoria encontrada ou null se não existir
     */
    public function buscarPorId(string $id): ?Categoria
    {
        return Categoria::find($id);
    }

    /**
     * Cria uma nova categoria no sistema
     *
     * @param  array  $dados  Array contendo 'nome' e 'cor' da categoria
     * @return Categoria Categoria criada com UUID gerado automaticamente
     */
    public function criar(array $dados): Categoria
    {
        Log::info('Criando categoria', ['dados' => $dados]);

        return Categoria::create([
            'nome' => $dados['nome'],
            'cor' => $dados['cor'],
        ]);
    }

    /**
     * Atualiza uma categoria existente
     *
     * @param  string  $id  UUID da categoria a ser atualizada
     * @param  array  $dados  Array com campos a atualizar ('nome', 'cor')
     * @return Categoria|null Retorna a categoria atualizada ou null se não encontrada
     */
    public function atualizar(string $id, array $dados): ?Categoria
    {
        $categoria = $this->buscarPorId($id);

        if (! $categoria) {
            return null;
        }

        Log::info('Atualizando categoria', ['id' => $id, 'dados' => $dados]);

        $categoria->update([
            'nome' => $dados['nome'] ?? $categoria->nome,
            'cor' => $dados['cor'] ?? $categoria->cor,
        ]);

        return $categoria->fresh();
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

        return $categoria->delete();
    }
}
