<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

/**
 * @author L. Palharês Rosa <lucianopalharesrosa@hotmail.com>
 */
class HealthController extends Controller
{
    use ApiResponse;

    /**
     * Retorna o status de saúde da API (Health Check)
     *
     * Verifica a disponibilidade da API e a conexão com o banco de dados.
     * Endpoint público usado para monitoramento (Kubernetes, AWS ELB, etc)
     *
     * @return JsonResponse Resposta JSON com versão PHP e status do database
     *                      - php_version: Versão do PHP em execução
     *                      - database: "ok" se conectado, "error" se falhou
     */
    public function check(): JsonResponse
    {
        $databaseStatus = 'ok';

        try {
            DB::connection()->getPdo();
        } catch (\Exception $e) {
            $databaseStatus = 'error';
        }

        return $this->successResponse([
            'php_version' => PHP_VERSION,
            'database' => $databaseStatus,
        ], 'API está funcionando corretamente.');
    }
}
