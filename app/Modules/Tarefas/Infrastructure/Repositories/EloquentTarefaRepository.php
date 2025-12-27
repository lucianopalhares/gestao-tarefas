<?php

declare(strict_types=1);

namespace App\Modules\Tarefas\Infrastructure\Repositories;

use App\Modules\Tarefas\Domain\Entities\Tarefa;
use App\Modules\Tarefas\Domain\Repositories\TarefaRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * @author L. Palharês Rosa <lucianopalharesrosa@hotmail.com>
 */
class EloquentTarefaRepository implements TarefaRepositoryInterface
{
    /**
     * Busca todas as tarefas com paginação
     */
    public function findAll(): LengthAwarePaginator
    {
        return Tarefa::with('categoria')->paginate(15);
    }

    /**
     * Busca tarefas com filtros aplicados
     */
    public function findWithFilters(?string $status, ?string $prioridade): LengthAwarePaginator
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
    public function findById(string $id): ?Tarefa
    {
        return Tarefa::with('categoria')->find($id);
    }

    /**
     * Cria uma nova tarefa
     */
    public function create(array $data): Tarefa
    {
        return Tarefa::create($data);
    }

    /**
     * Atualiza uma tarefa existente
     */
    public function update(Tarefa $tarefa, array $data): Tarefa
    {
        $tarefa->update($data);

        return $tarefa->fresh('categoria');
    }

    /**
     * Remove uma tarefa
     */
    public function delete(Tarefa $tarefa): bool
    {
        return $tarefa->delete();
    }

    /**
     * Marca uma tarefa como concluída
     */
    public function markAsCompleted(Tarefa $tarefa): Tarefa
    {
        $tarefa->update([
            'status' => 'concluida',
            'data_conclusao' => Carbon::now(),
        ]);

        return $tarefa->fresh('categoria');
    }
}
