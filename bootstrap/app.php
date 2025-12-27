<?php

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // ModelNotFoundException -> 404
        $exceptions->render(function (ModelNotFoundException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Recurso não encontrado.',
                'data' => null,
            ], 404);
        });

        // ValidationException -> 422
        $exceptions->render(function (ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Erro de validação.',
                'data' => null,
                'errors' => $e->errors(),
            ], 422);
        });

        // NotFoundHttpException -> 404
        $exceptions->render(function (NotFoundHttpException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Rota não encontrada.',
                'data' => null,
            ], 404);
        });

        // Exception genérica -> 500
        $exceptions->render(function (\Exception $e) {
            Log::error('Erro não tratado na aplicação', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            $message = app()->environment('production')
                ? 'Erro interno do servidor.'
                : $e->getMessage();

            return response()->json([
                'status' => 'error',
                'message' => $message,
                'data' => null,
            ], 500);
        });
    })->create();
