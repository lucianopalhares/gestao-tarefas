<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;

class CategoriaService
{
    /**
     * Lista todas as categorias
     */
    public function listarTodas(): Collection
    {
        return Categoria::all();
    }

    /**
     * Busca uma categoria por ID
     */
    public function buscarPorId(string $id): ?Categoria
    {
        return Categoria::find($id);
    }

    /**
     * Cria uma nova categoria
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
     */
    public function atualizar(string $id, array $dados): ?Categoria
    {
        $categoria = $this->buscarPorId($id);

        if (!$categoria) {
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
     * Remove uma categoria
     */
    public function remover(string $id): bool
    {
        $categoria = $this->buscarPorId($id);

        if (!$categoria) {
            return false;
        }

        Log::info('Removendo categoria', ['id' => $id]);

        return $categoria->delete();
    }
}
