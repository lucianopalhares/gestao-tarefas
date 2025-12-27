<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoriaRequest;
use App\Http\Requests\UpdateCategoriaRequest;
use App\Http\Resources\CategoriaResource;
use App\Services\CategoriaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CategoriaController extends Controller
{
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
        
        return (new CategoriaResource($categoria))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Exibe uma categoria específica
     */
    public function show(string $id): CategoriaResource|JsonResponse
    {
        $categoria = $this->categoriaService->buscarPorId($id);
        
        if (!$categoria) {
            return response()->json([
                'message' => 'Categoria não encontrada.',
            ], 404);
        }
        
        return new CategoriaResource($categoria);
    }

    /**
     * Atualiza uma categoria específica
     */
    public function update(UpdateCategoriaRequest $request, string $id): CategoriaResource|JsonResponse
    {
        $categoria = $this->categoriaService->atualizar($id, $request->validated());
        
        if (!$categoria) {
            return response()->json([
                'message' => 'Categoria não encontrada.',
            ], 404);
        }
        
        return new CategoriaResource($categoria);
    }

    /**
     * Remove uma categoria específica
     */
    public function destroy(string $id): JsonResponse
    {
        $removido = $this->categoriaService->remover($id);
        
        if (!$removido) {
            return response()->json([
                'message' => 'Categoria não encontrada.',
            ], 404);
        }
        
        return response()->json([
            'message' => 'Categoria removida com sucesso.',
        ], 200);
    }
}
