<?php

declare(strict_types=1);

use App\Http\Controllers\Api\CategoriaController;
use App\Http\Controllers\Api\HealthController;
use App\Http\Controllers\Api\TarefaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Rota de Health Check (monitoramento)
Route::get('/health', [HealthController::class, 'check'])
    ->name('health.check');

// Rotas de API Resources para Categorias
Route::apiResource('categorias', CategoriaController::class);

// Rotas de API Resources para Tarefas
Route::apiResource('tarefas', TarefaController::class);

// Rota adicional para marcar tarefa como concluída
Route::patch('tarefas/{id}/concluir', [TarefaController::class, 'marcarConcluida'])
    ->name('tarefas.concluir');
