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
        try {
            return Categoria::create([
                'nome' => $dados['nome'],
                'cor' => $dados['cor'],
            ]);
        } catch (\Exception $e) {
            Log::error('Erro ao criar categoria', [
                'dados' => $dados,
                'erro' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }

    /**
     * Atualiza uma categoria existente
     */
    public function atualizar(string $id, array $dados): ?Categoria
    {
        try {
            $categoria = $this->buscarPorId($id);

            if (!$categoria) {
                return null;
            }

            $categoria->update([
                'nome' => $dados['nome'] ?? $categoria->nome,
                'cor' => $dados['cor'] ?? $categoria->cor,
            ]);

            return $categoria->fresh();
        } catch (\Exception $e) {
            Log::error('Erro ao atualizar categoria', [
                'id' => $id,
                'dados' => $dados,
                'erro' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }

    /**
     * Remove uma categoria
     */
    public function remover(string $id): bool
    {
        try {
            $categoria = $this->buscarPorId($id);

            if (!$categoria) {
                return false;
            }

            return $categoria->delete();
        } catch (\Exception $e) {
            Log::error('Erro ao remover categoria', [
                'id' => $id,
                'erro' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }
}
