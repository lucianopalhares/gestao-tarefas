<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Tarefa;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class TarefaService
{
    /**
     * Lista todas as tarefas com relacionamentos paginadas
     */
    public function listarTodas(): LengthAwarePaginator
    {
        return Tarefa::with('categoria')->paginate(15);
    }

    /**
     * Lista tarefas com filtros opcionais combinados e paginação
     */
    public function listarComFiltros(?string $status = null, ?string $prioridade = null): LengthAwarePaginator
    {
        $query = Tarefa::with('categoria');

        if ($status) {
            $query->where('status', $status);
        }

        if ($prioridade) {
            $query->where('prioridade', $prioridade);
        }

        return $query->paginate(15);
    }

    /**
     * Busca uma tarefa por ID
     */
    public function buscarPorId(string $id): ?Tarefa
    {
        return Tarefa::with('categoria')->find($id);
    }

    /**
     * Cria uma nova tarefa
     */
    public function criar(array $dados): Tarefa
    {
        try {
            return Tarefa::create([
                'titulo' => $dados['titulo'],
                'descricao' => $dados['descricao'] ?? null,
                'categoria_id' => $dados['categoria_id'],
                'prioridade' => $dados['prioridade'],
                'status' => $dados['status'] ?? 'pendente',
                'data_vencimento' => $dados['data_vencimento'],
                'data_conclusao' => $dados['data_conclusao'] ?? null,
            ]);
        } catch (\Exception $e) {
            Log::error('Erro ao criar tarefa', [
                'dados' => $dados,
                'erro' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }

    /**
     * Atualiza uma tarefa existente
     */
    public function atualizar(string $id, array $dados): ?Tarefa
    {
        try {
            $tarefa = $this->buscarPorId($id);

            if (!$tarefa) {
                return null;
            }

            $tarefa->update([
                'titulo' => $dados['titulo'] ?? $tarefa->titulo,
                'descricao' => $dados['descricao'] ?? $tarefa->descricao,
                'categoria_id' => $dados['categoria_id'] ?? $tarefa->categoria_id,
                'prioridade' => $dados['prioridade'] ?? $tarefa->prioridade,
                'status' => $dados['status'] ?? $tarefa->status,
                'data_vencimento' => $dados['data_vencimento'] ?? $tarefa->data_vencimento,
                'data_conclusao' => $dados['data_conclusao'] ?? $tarefa->data_conclusao,
            ]);

            return $tarefa->fresh(['categoria']);
        } catch (\Exception $e) {
            Log::error('Erro ao atualizar tarefa', [
                'id' => $id,
                'dados' => $dados,
                'erro' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }

    /**
     * Remove uma tarefa
     */
    public function remover(string $id): bool
    {
        try {
            $tarefa = $this->buscarPorId($id);

            if (!$tarefa) {
                return false;
            }

            return $tarefa->delete();
        } catch (\Exception $e) {
            Log::error('Erro ao remover tarefa', [
                'id' => $id,
                'erro' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }

    /**
     * Marca uma tarefa como concluída
     */
    public function marcarComoConcluida(string $id): ?Tarefa
    {
        try {
            $tarefa = $this->buscarPorId($id);

            if (!$tarefa) {
                return null;
            }

            $tarefa->update([
                'status' => 'concluida',
                'data_conclusao' => Carbon::now(),
            ]);

            return $tarefa->fresh(['categoria']);
        } catch (\Exception $e) {
            Log::error('Erro ao marcar tarefa como concluída', [
                'id' => $id,
                'erro' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }

    /**
     * Lista tarefas por status
     */
    public function listarPorStatus(string $status): Collection
    {
        return Tarefa::with('categoria')
            ->where('status', $status)
            ->get();
    }

    /**
     * Lista tarefas por prioridade
     */
    public function listarPorPrioridade(string $prioridade): Collection
    {
        return Tarefa::with('categoria')
            ->where('prioridade', $prioridade)
            ->get();
    }
}
