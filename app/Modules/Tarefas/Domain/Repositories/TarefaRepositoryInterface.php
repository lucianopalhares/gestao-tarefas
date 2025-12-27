<?php

declare(strict_types=1);

namespace App\Modules\Tarefas\Domain\Repositories;

use App\Modules\Tarefas\Domain\Entities\Tarefa;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * @author L. Palharês Rosa <lucianopalharesrosa@hotmail.com>
 */
interface TarefaRepositoryInterface
{
    public function findAll(): LengthAwarePaginator;

    public function findWithFilters(?string $status, ?string $prioridade): LengthAwarePaginator;

    public function findById(string $id): ?Tarefa;

    public function create(array $data): Tarefa;

    public function update(Tarefa $tarefa, array $data): Tarefa;

    public function delete(Tarefa $tarefa): bool;

    public function markAsCompleted(Tarefa $tarefa): Tarefa;
}
