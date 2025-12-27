<?php

declare(strict_types=1);

namespace App\Modules\Tarefas\Application\Services;

use App\Modules\Tarefas\Application\DTOs\CreateTarefaDTO;
use App\Modules\Tarefas\Application\DTOs\UpdateTarefaDTO;
use App\Modules\Tarefas\Domain\Entities\Tarefa;
use App\Modules\Tarefas\Domain\Repositories\TarefaRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;

/**
 * @author L. Palharês Rosa <lucianopalharesrosa@hotmail.com>
 */
class TarefaService
{
    /**
     * @param  TarefaRepositoryInterface  $repository  Repositório de tarefas injetado via DI
     */
    public function __construct(
        private readonly TarefaRepositoryInterface $repository
    ) {}

    /**
     * Lista todas as tarefas do sistema com paginação
     *
     * Retorna tarefas com relacionamento de categoria carregado (eager loading)
     * paginadas em grupos de 15 itens por página
     *
     * @return LengthAwarePaginator Paginador com tarefas e suas categorias
     */
    public function listarTodas(): LengthAwarePaginator
    {
        return $this->repository->findAll();
    }

    /**
     * Lista tarefas com filtros opcionais de status e/ou prioridade
     *
     * Permite filtrar tarefas por status, prioridade ou ambos simultaneamente.
     * Retorna tarefas paginadas em grupos de 15 itens
     *
     * @param  string|null  $status  Status da tarefa (pendente, em_andamento, concluida, cancelada)
     * @param  string|null  $prioridade  Prioridade da tarefa (urgente, alta, media, baixa)
     * @return LengthAwarePaginator Paginador com tarefas filtradas
     */
    public function listarComFiltros(?string $status = null, ?string $prioridade = null): LengthAwarePaginator
    {
        return $this->repository->findWithFilters($status, $prioridade);
    }

    /**
     * Busca uma tarefa específica por seu ID
     *
     * @param  string  $id  UUID da tarefa
     * @return Tarefa|null Retorna a tarefa com categoria ou null se não existir
     */
    public function buscarPorId(string $id): ?Tarefa
    {
        return $this->repository->findById($id);
    }

    /**
     * Cria uma nova tarefa no sistema
     *
     * @param  CreateTarefaDTO  $dto  DTO contendo dados da tarefa
     * @return Tarefa Tarefa criada com UUID gerado automaticamente
     */
    public function criar(CreateTarefaDTO $dto): Tarefa
    {
        Log::info('Criando tarefa', ['dados' => $dto->toArray()]);

        return $this->repository->create($dto->toArray());
    }

    /**
     * Atualiza uma tarefa existente
     *
     * Permite atualização parcial dos campos. Apenas os campos fornecidos
     * no DTO serão atualizados
     *
     * @param  string  $id  UUID da tarefa a ser atualizada
     * @param  UpdateTarefaDTO  $dto  DTO com campos a atualizar
     * @return Tarefa|null Retorna a tarefa atualizada ou null se não encontrada
     */
    public function atualizar(string $id, UpdateTarefaDTO $dto): ?Tarefa
    {
        $tarefa = $this->buscarPorId($id);

        if (! $tarefa) {
            return null;
        }

        Log::info('Atualizando tarefa', ['id' => $id, 'dados' => $dto->toArray()]);

        return $this->repository->update($tarefa, $dto->toArray());
    }

    /**
     * Remove uma tarefa do sistema
     *
     * @param  string  $id  UUID da tarefa a ser removida
     * @return bool Retorna true se removida com sucesso, false se não encontrada
     */
    public function remover(string $id): bool
    {
        $tarefa = $this->buscarPorId($id);

        if (! $tarefa) {
            return false;
        }

        Log::info('Removendo tarefa', ['id' => $id]);

        return $this->repository->delete($tarefa);
    }

    /**
     * Marca uma tarefa como concluída
     *
     * Atualiza o status para 'concluida' e define a data_conclusao
     * com a data/hora atual do sistema
     *
     * @param  string  $id  UUID da tarefa a ser marcada como concluída
     * @return Tarefa|null Retorna a tarefa atualizada ou null se não encontrada
     */
    public function marcarComoConcluida(string $id): ?Tarefa
    {
        $tarefa = $this->buscarPorId($id);

        if (! $tarefa) {
            return null;
        }

        Log::info('Marcando tarefa como concluída', ['id' => $id]);

        return $this->repository->markAsCompleted($tarefa);
    }
}
