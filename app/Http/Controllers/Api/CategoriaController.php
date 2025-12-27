<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoriaRequest;
use App\Http\Requests\UpdateCategoriaRequest;
use App\Http\Resources\CategoriaResource;
use App\Modules\Categorias\Application\DTOs\CreateCategoriaDTO;
use App\Modules\Categorias\Application\DTOs\UpdateCategoriaDTO;
use App\Modules\Categorias\Application\Services\CategoriaService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * @author L. Palharês Rosa <lucianopalharesrosa@hotmail.com>
 */
class CategoriaController extends Controller
{
    use ApiResponse;

    /**
     * Construtor com injeção de dependência do serviço de categorias
     *
     * @param  CategoriaService  $categoriaService  Serviço responsável pela lógica de negócio
     */
    public function __construct(
        private readonly CategoriaService $categoriaService
    ) {}

    /**
     * Lista todas as categorias do sistema
     *
     * @return AnonymousResourceCollection Collection de recursos CategoriaResource
     */
    public function index(): AnonymousResourceCollection
    {
        $categorias = $this->categoriaService->listarTodas();

        return CategoriaResource::collection($categorias);
    }

    /**
     * Armazena uma nova categoria no sistema
     *
     * @param  StoreCategoriaRequest  $request  Request validado contendo nome e cor
     * @return JsonResponse Resposta JSON padronizada com categoria criada (201)
     */
    public function store(StoreCategoriaRequest $request): JsonResponse
    {
        $dto = CreateCategoriaDTO::fromArray($request->validated());
        $categoria = $this->categoriaService->criar($dto);

        return $this->successResponse(
            new CategoriaResource($categoria),
            'Categoria criada com sucesso.',
            201
        );
    }

    /**
     * Exibe uma categoria específica por ID
     *
     * @param  string  $id  UUID da categoria
     * @return JsonResponse Resposta JSON com categoria encontrada (200) ou erro (404)
     */
    public function show(string $id): JsonResponse
    {
        $categoria = $this->categoriaService->buscarPorId($id);

        if (! $categoria) {
            return $this->errorResponse('Categoria não encontrada.', 404);
        }

        return $this->successResponse(
            new CategoriaResource($categoria),
            'Categoria encontrada com sucesso.'
        );
    }

    /**
     * Atualiza uma categoria existente
     *
     * @param  UpdateCategoriaRequest  $request  Request validado com dados a atualizar
     * @param  string  $id  UUID da categoria
     * @return JsonResponse Resposta JSON com categoria atualizada (200) ou erro (404)
     */
    public function update(UpdateCategoriaRequest $request, string $id): JsonResponse
    {
        $dto = UpdateCategoriaDTO::fromArray($request->validated());
        $categoria = $this->categoriaService->atualizar($id, $dto);

        if (! $categoria) {
            return $this->errorResponse('Categoria não encontrada.', 404);
        }

        return $this->successResponse(
            new CategoriaResource($categoria),
            'Categoria atualizada com sucesso.'
        );
    }

    /**
     * Remove uma categoria do sistema
     *
     * @param  string  $id  UUID da categoria
     * @return JsonResponse Resposta JSON confirmando remoção (200) ou erro (404)
     */
    public function destroy(string $id): JsonResponse
    {
        $removido = $this->categoriaService->remover($id);

        if (! $removido) {
            return $this->errorResponse('Categoria não encontrada.', 404);
        }

        return $this->successResponse(
            null,
            'Categoria removida com sucesso.'
        );
    }
}
