<?php

namespace App\Http\Middleware;

use App\Infrastructure\Core\Services\IdempotencyService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\Response as BaseResponse;

class IdempotencyMiddleware
{
    public function __construct(
        private IdempotencyService $idempotencyService
    ) {}

    public function handle(Request $request, Closure $next): BaseResponse
    {
        // Only apply to POST, PUT, PATCH requests
        if (!in_array($request->method(), ['POST', 'PUT', 'PATCH'])) {
            return $next($request);
        }

        $idempotencyKey = $request->header('Idempotency-Key');

        // If no idempotency key provided, proceed normally
        if (!$idempotencyKey) {
            return $next($request);
        }

        // Validate idempotency key format
        if (!$this->idempotencyService->isValidKey($idempotencyKey)) {
            return response()->json([
                'error' => 'Invalid idempotency key format',
                'message' => 'Idempotency key must be 10-128 characters long and contain only alphanumeric characters, hyphens, and underscores'
            ], 400);
        }

        // Check if request was already processed
        if ($this->idempotencyService->isProcessed($idempotencyKey)) {
            $cachedResult = $this->idempotencyService->getResult($idempotencyKey);
            
            if ($cachedResult instanceof Response) {
                return $cachedResult;
            }
            
            // If cached result is not a Response object, return it as JSON
            return response()->json($cachedResult, 200);
        }

        // Process the request
        $response = $next($request);

        // Store the response for future identical requests
        if ($response->isSuccessful()) {
            $this->idempotencyService->storeResult($idempotencyKey, $response);
        }

        return $response;
    }
}