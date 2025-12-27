<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTarefaRequest;
use App\Http\Requests\UpdateTarefaRequest;
use App\Http\Resources\TarefaResource;
use App\Services\TarefaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TarefaController extends Controller
{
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

        // Se tiver filtro de status
        if ($status) {
            $tarefas = $this->tarefaService->listarPorStatus($status);
        }
        // Se tiver filtro de prioridade
        elseif ($prioridade) {
            $tarefas = $this->tarefaService->listarPorPrioridade($prioridade);
        }
        // Sem filtros, listar todas
        else {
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
        
        return (new TarefaResource($tarefa))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Exibe uma tarefa específica
     */
    public function show(string $id): TarefaResource|JsonResponse
    {
        $tarefa = $this->tarefaService->buscarPorId($id);
        
        if (!$tarefa) {
            return response()->json([
                'message' => 'Tarefa não encontrada.',
            ], 404);
        }
        
        return new TarefaResource($tarefa);
    }

    /**
     * Atualiza uma tarefa específica
     */
    public function update(UpdateTarefaRequest $request, string $id): TarefaResource|JsonResponse
    {
        $tarefa = $this->tarefaService->atualizar($id, $request->validated());
        
        if (!$tarefa) {
            return response()->json([
                'message' => 'Tarefa não encontrada.',
            ], 404);
        }
        
        return new TarefaResource($tarefa);
    }

    /**
     * Remove uma tarefa específica
     */
    public function destroy(string $id): JsonResponse
    {
        $removido = $this->tarefaService->remover($id);
        
        if (!$removido) {
            return response()->json([
                'message' => 'Tarefa não encontrada.',
            ], 404);
        }
        
        return response()->json([
            'message' => 'Tarefa removida com sucesso.',
        ], 200);
    }

    /**
     * Marca uma tarefa como concluída
     */
    public function marcarConcluida(string $id): TarefaResource|JsonResponse
    {
        $tarefa = $this->tarefaService->marcarComoConcluida($id);
        
        if (!$tarefa) {
            return response()->json([
                'message' => 'Tarefa não encontrada.',
            ], 404);
        }
        
        return new TarefaResource($tarefa);
    }
}
