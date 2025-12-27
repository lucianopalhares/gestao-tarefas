<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class HealthController extends Controller
{
    use ApiResponse;

    /**
     * Retorna o status de saúde da API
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
