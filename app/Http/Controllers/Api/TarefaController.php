<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTarefaRequest;
use App\Http\Requests\UpdateTarefaRequest;
use App\Http\Resources\TarefaResource;
use App\Modules\Tarefas\Application\DTOs\CreateTarefaDTO;
use App\Modules\Tarefas\Application\DTOs\UpdateTarefaDTO;
use App\Modules\Tarefas\Application\Services\TarefaService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * @author L. Palharês Rosa <lucianopalharesrosa@hotmail.com>
 */
class TarefaController extends Controller
{
    use ApiResponse;

    /**
     * Construtor com injeção de dependência do serviço de tarefas
     *
     * @param  TarefaService  $tarefaService  Serviço responsável pela lógica de negócio
     */
    public function __construct(
        private readonly TarefaService $tarefaService
    ) {}

    /**
     * Lista todas as tarefas com filtros opcionais e paginação
     *
     * Aceita query parameters: ?status=X&prioridade=Y
     * Retorna tarefas paginadas (15 por página) com relacionamento de categoria
     *
     * @param  Request  $request  Request HTTP com query parameters opcionais
     * @return AnonymousResourceCollection Collection paginada de recursos TarefaResource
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
     * Armazena uma nova tarefa no sistema
     *
     * @param  StoreTarefaRequest  $request  Request validado com dados da tarefa
     * @return JsonResponse Resposta JSON padronizada com tarefa criada (201)
     */
    public function store(StoreTarefaRequest $request): JsonResponse
    {
        $dto = CreateTarefaDTO::fromArray($request->validated());
        $tarefa = $this->tarefaService->criar($dto);
        $tarefa->load('categoria');

        return $this->successResponse(
            new TarefaResource($tarefa),
            'Tarefa criada com sucesso.',
            201
        );
    }

    /**
     * Exibe uma tarefa específica por ID
     *
     * @param  string  $id  UUID da tarefa
     * @return JsonResponse Resposta JSON com tarefa encontrada (200) ou erro (404)
     */
    public function show(string $id): JsonResponse
    {
        $tarefa = $this->tarefaService->buscarPorId($id);

        if (! $tarefa) {
            return $this->errorResponse('Tarefa não encontrada.', 404);
        }

        return $this->successResponse(
            new TarefaResource($tarefa),
            'Tarefa encontrada com sucesso.'
        );
    }

    /**
     * Atualiza uma tarefa existente
     *
     * Permite atualização parcial dos campos da tarefa
     *
     * @param  UpdateTarefaRequest  $request  Request validado com dados a atualizar
     * @param  string  $id  UUID da tarefa
     * @return JsonResponse Resposta JSON com tarefa atualizada (200) ou erro (404)
     */
    public function update(UpdateTarefaRequest $request, string $id): JsonResponse
    {
        $dto = UpdateTarefaDTO::fromArray($request->validated());
        $tarefa = $this->tarefaService->atualizar($id, $dto);

        if (! $tarefa) {
            return $this->errorResponse('Tarefa não encontrada.', 404);
        }

        return $this->successResponse(
            new TarefaResource($tarefa),
            'Tarefa atualizada com sucesso.'
        );
    }

    /**
     * Remove uma tarefa do sistema
     *
     * @param  string  $id  UUID da tarefa
     * @return JsonResponse Resposta JSON confirmando remoção (200) ou erro (404)
     */
    public function destroy(string $id): JsonResponse
    {
        $removido = $this->tarefaService->remover($id);

        if (! $removido) {
            return $this->errorResponse('Tarefa não encontrada.', 404);
        }

        return $this->successResponse(
            null,
            'Tarefa removida com sucesso.'
        );
    }

    /**
     * Marca uma tarefa como concluída
     *
     * Define automaticamente status como 'concluida' e registra data_conclusao
     *
     * @param  string  $id  UUID da tarefa
     * @return JsonResponse Resposta JSON com tarefa concluída (200) ou erro (404)
     */
    public function marcarConcluida(string $id): JsonResponse
    {
        $tarefa = $this->tarefaService->marcarComoConcluida($id);

        if (! $tarefa) {
            return $this->errorResponse('Tarefa não encontrada.', 404);
        }

        return $this->successResponse(
            new TarefaResource($tarefa),
            'Tarefa marcada como concluída com sucesso.'
        );
    }
}
