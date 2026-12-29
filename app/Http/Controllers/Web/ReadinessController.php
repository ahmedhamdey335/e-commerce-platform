<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReadinessController extends Controller
{
    /**
     * Lightweight stateless readiness check verifying database and cache connectivity.
     */
    public function __invoke(): JsonResponse
    {
        $checks = [
            'database' => 'ok',
            'cache' => 'ok',
        ];
        $healthy = true;

        try {
            DB::select('SELECT 1');
        } catch (\Throwable $e) {
            $checks['database'] = 'error';
            $healthy = false;
            Log::error('Readiness check failed for database.', ['error' => $e->getMessage()]);
        }

        try {
            Cache::store()->get('health:readiness');
        } catch (\Throwable $e) {
            $checks['cache'] = 'error';
            $healthy = false;
            Log::warning('Readiness check failed for cache.', ['error' => $e->getMessage()]);
        }

        return response()->json([
            'status' => $healthy ? 'ok' : 'unavailable',
            'checks' => $checks,
        ], $healthy ? 200 : 503, [
            'Cache-Control' => 'no-store, private',
        ]);
    }
}
