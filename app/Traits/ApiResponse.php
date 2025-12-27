<?php

declare(strict_types=1);

namespace App\Traits;

use Illuminate\Http\JsonResponse;

/**
 * @author L. Palharês Rosa <lucianopalharesrosa@hotmail.com>
 */
trait ApiResponse
{
    /**
     * Resposta de sucesso padronizada
     */
    protected function successResponse(mixed $data, string $message = 'Operação realizada com sucesso.', int $code = 200): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    /**
     * Resposta de erro padronizada
     */
    protected function errorResponse(string $message, int $code = 400): JsonResponse
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
            'data' => null,
        ], $code);
    }

    /**
     * Resposta de erro de validação padronizada
     */
    protected function validationErrorResponse(array $errors, string $message = 'Erro de validação.'): JsonResponse
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
            'data' => null,
            'errors' => $errors,
        ], 422);
    }
}
