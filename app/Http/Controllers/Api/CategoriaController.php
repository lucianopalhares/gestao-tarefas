<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoriaRequest;
use App\Http\Requests\UpdateCategoriaRequest;
use App\Http\Resources\CategoriaResource;
use App\Services\CategoriaService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CategoriaController extends Controller
{
    use ApiResponse;

    /**
     * Construtor com injeção de dependência
     */
    public function __construct(
        private readonly CategoriaService $categoriaService
    ) {}

    /**
     * Lista todas as categorias
     */
    public function index(): AnonymousResourceCollection
    {
        $categorias = $this->categoriaService->listarTodas();
        
        return CategoriaResource::collection($categorias);
    }

    /**
     * Armazena uma nova categoria
     */
    public function store(StoreCategoriaRequest $request): JsonResponse
    {
        $categoria = $this->categoriaService->criar($request->validated());

        return $this->successResponse(
            new CategoriaResource($categoria),
            'Categoria criada com sucesso.',
            201
        );
    }

    /**
     * Exibe uma categoria específica
     */
    public function show(string $id): JsonResponse
    {
        $categoria = $this->categoriaService->buscarPorId($id);

        if (!$categoria) {
            return $this->errorResponse('Categoria não encontrada.', 404);
        }

        return $this->successResponse(
            new CategoriaResource($categoria),
            'Categoria encontrada com sucesso.'
        );
    }

    /**
     * Atualiza uma categoria específica
     */
    public function update(UpdateCategoriaRequest $request, string $id): JsonResponse
    {
        $categoria = $this->categoriaService->atualizar($id, $request->validated());

        if (!$categoria) {
            return $this->errorResponse('Categoria não encontrada.', 404);
        }

        return $this->successResponse(
            new CategoriaResource($categoria),
            'Categoria atualizada com sucesso.'
        );
    }

    /**
     * Remove uma categoria específica
     */
    public function destroy(string $id): JsonResponse
    {
        $removido = $this->categoriaService->remover($id);

        if (!$removido) {
            return $this->errorResponse('Categoria não encontrada.', 404);
        }

        return $this->successResponse(
            null,
            'Categoria removida com sucesso.'
        );
    }
}
