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
     * Lista todas as tarefas do sistema com paginação
     *
     * Retorna tarefas com relacionamento de categoria carregado (eager loading)
     * paginadas em grupos de 15 itens por página
     *
     * @return LengthAwarePaginator Paginador com tarefas e suas categorias
     */
    public function listarTodas(): LengthAwarePaginator
    {
        return Tarefa::with('categoria')->paginate(15);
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
     * Busca uma tarefa específica por seu ID
     *
     * @param  string  $id  UUID da tarefa
     * @return Tarefa|null Retorna a tarefa com categoria ou null se não existir
     */
    public function buscarPorId(string $id): ?Tarefa
    {
        return Tarefa::with('categoria')->find($id);
    }

    /**
     * Cria uma nova tarefa no sistema
     *
     * @param  array  $dados  Array contendo dados da tarefa:
     *                        - titulo (obrigatório)
     *                        - descricao (opcional)
     *                        - categoria_id (obrigatório, UUID)
     *                        - prioridade (obrigatório: urgente|alta|media|baixa)
     *                        - status (opcional, padrão: pendente)
     *                        - data_vencimento (obrigatório, datetime)
     *                        - data_conclusao (opcional, datetime)
     * @return Tarefa Tarefa criada com UUID gerado automaticamente
     */
    public function criar(array $dados): Tarefa
    {
        Log::info('Criando tarefa', ['dados' => $dados]);

        return Tarefa::create([
            'titulo' => $dados['titulo'],
            'descricao' => $dados['descricao'] ?? null,
            'categoria_id' => $dados['categoria_id'],
            'prioridade' => $dados['prioridade'],
            'status' => $dados['status'] ?? 'pendente',
            'data_vencimento' => $dados['data_vencimento'],
            'data_conclusao' => $dados['data_conclusao'] ?? null,
        ]);
    }

    /**
     * Atualiza uma tarefa existente
     *
     * Permite atualização parcial dos campos. Apenas os campos fornecidos
     * no array $dados serão atualizados
     *
     * @param  string  $id  UUID da tarefa a ser atualizada
     * @param  array  $dados  Array com campos a atualizar (titulo, descricao, categoria_id, prioridade, status, data_vencimento, data_conclusao)
     * @return Tarefa|null Retorna a tarefa atualizada ou null se não encontrada
     */
    public function atualizar(string $id, array $dados): ?Tarefa
    {
        $tarefa = $this->buscarPorId($id);

        if (! $tarefa) {
            return null;
        }

        Log::info('Atualizando tarefa', ['id' => $id, 'dados' => $dados]);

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

        return $tarefa->delete();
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

        $tarefa->update([
            'status' => 'concluida',
            'data_conclusao' => Carbon::now(),
        ]);

        return $tarefa->fresh(['categoria']);
    }

    /**
     * Lista tarefas filtradas por status específico
     *
     * @param  string  $status  Status para filtrar (pendente, em_andamento, concluida, cancelada)
     * @return Collection Coleção de tarefas com o status especificado
     */
    public function listarPorStatus(string $status): Collection
    {
        return Tarefa::with('categoria')
            ->where('status', $status)
            ->get();
    }

    /**
     * Lista tarefas filtradas por prioridade específica
     *
     * @param  string  $prioridade  Prioridade para filtrar (urgente, alta, media, baixa)
     * @return Collection Coleção de tarefas com a prioridade especificada
     */
    public function listarPorPrioridade(string $prioridade): Collection
    {
        return Tarefa::with('categoria')
            ->where('prioridade', $prioridade)
            ->get();
    }
}
