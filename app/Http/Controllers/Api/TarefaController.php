<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTarefaRequest;
use App\Http\Requests\UpdateTarefaRequest;
use App\Http\Resources\TarefaResource;
use App\Services\TarefaService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TarefaController extends Controller
{
    use ApiResponse;

    /**
     * Construtor com injeção de dependência
     */
    public function __construct(
        private readonly TarefaService $tarefaService
    ) {}

    /**
     * Lista todas as tarefas com filtros opcionais
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $status = $request->query('status');
        $prioridade = $request->query('prioridade');

        // Se houver qualquer filtro, usar método com filtros
        if ($status || $prioridade) {
            $tarefas = $this->tarefaService->listarComFiltros($status, $prioridade);
        } else {
            // Sem filtros, listar todas
            $tarefas = $this->tarefaService->listarTodas();
        }
        
        return TarefaResource::collection($tarefas);
    }

    /**
     * Armazena uma nova tarefa
     */
    public function store(StoreTarefaRequest $request): JsonResponse
    {
        $tarefa = $this->tarefaService->criar($request->validated());
        $tarefa->load('categoria');

        return $this->successResponse(
            new TarefaResource($tarefa),
            'Tarefa criada com sucesso.',
            201
        );
    }

    /**
     * Exibe uma tarefa específica
     */
    public function show(string $id): JsonResponse
    {
        $tarefa = $this->tarefaService->buscarPorId($id);

        if (!$tarefa) {
            return $this->errorResponse('Tarefa não encontrada.', 404);
        }

        return $this->successResponse(
            new TarefaResource($tarefa),
            'Tarefa encontrada com sucesso.'
        );
    }

    /**
     * Atualiza uma tarefa específica
     */
    public function update(UpdateTarefaRequest $request, string $id): JsonResponse
    {
        $tarefa = $this->tarefaService->atualizar($id, $request->validated());

        if (!$tarefa) {
            return $this->errorResponse('Tarefa não encontrada.', 404);
        }

        return $this->successResponse(
            new TarefaResource($tarefa),
            'Tarefa atualizada com sucesso.'
        );
    }

    /**
     * Remove uma tarefa específica
     */
    public function destroy(string $id): JsonResponse
    {
        $removido = $this->tarefaService->remover($id);

        if (!$removido) {
            return $this->errorResponse('Tarefa não encontrada.', 404);
        }

        return $this->successResponse(
            null,
            'Tarefa removida com sucesso.'
        );
    }

    /**
     * Marca uma tarefa como concluída
     */
    public function marcarConcluida(string $id): JsonResponse
    {
        $tarefa = $this->tarefaService->marcarComoConcluida($id);

        if (!$tarefa) {
            return $this->errorResponse('Tarefa não encontrada.', 404);
        }

        return $this->successResponse(
            new TarefaResource($tarefa),
            'Tarefa marcada como concluída com sucesso.'
        );
    }
}
