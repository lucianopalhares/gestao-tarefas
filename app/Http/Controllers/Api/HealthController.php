<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class HealthController extends Controller
{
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

        return response()->json([
            'status' => 'ok',
            'php_version' => PHP_VERSION,
            'database' => $databaseStatus,
        ], 200);
    }
}
