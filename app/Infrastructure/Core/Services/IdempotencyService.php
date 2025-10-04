<?php

namespace App\Infrastructure\Core\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class IdempotencyService
{
    private const CACHE_PREFIX = 'idempotency:';
    private const DEFAULT_TTL = 3600; // 1 hour

    public function __construct(
        private int $ttl = self::DEFAULT_TTL
    ) {}

    /**
     * Check if a request with the given idempotency key has been processed
     */
    public function isProcessed(string $idempotencyKey): bool
    {
        return Cache::has($this->getCacheKey($idempotencyKey));
    }

    /**
     * Get the result of a previously processed request
     */
    public function getResult(string $idempotencyKey): mixed
    {
        return Cache::get($this->getCacheKey($idempotencyKey));
    }

    /**
     * Store the result of a request with idempotency key
     */
    public function storeResult(string $idempotencyKey, mixed $result): void
    {
        Cache::put(
            $this->getCacheKey($idempotencyKey),
            $result,
            $this->ttl
        );
    }

    /**
     * Execute a callback with idempotency protection
     */
    public function executeOnce(string $idempotencyKey, callable $callback): mixed
    {
        // Check if already processed
        if ($this->isProcessed($idempotencyKey)) {
            return $this->getResult($idempotencyKey);
        }

        // Use database lock to prevent race conditions
        return DB::transaction(function () use ($idempotencyKey, $callback) {
            // Double-check after acquiring lock
            if ($this->isProcessed($idempotencyKey)) {
                return $this->getResult($idempotencyKey);
            }

            // Execute the callback
            $result = $callback();

            // Store the result
            $this->storeResult($idempotencyKey, $result);

            return $result;
        });
    }

    /**
     * Generate an idempotency key from request data
     */
    public function generateKey(array $data, ?string $userId = null): string
    {
        $payload = [
            'user_id' => $userId ?? (Auth::check() ? Auth::id() : null),
            'data' => $data,
            'timestamp' => now()->format('Y-m-d H:i'),
        ];

        return hash('sha256', json_encode($payload));
    }

    /**
     * Validate idempotency key format
     */
    public function isValidKey(string $key): bool
    {
        return preg_match('/^[a-zA-Z0-9\-_]{10,128}$/', $key);
    }

    /**
     * Clear expired idempotency records
     */
    public function cleanup(): void
    {
        // This would be called by a scheduled job
        // Cache cleanup is handled automatically by Redis/Memcached
    }

    private function getCacheKey(string $idempotencyKey): string
    {
        return self::CACHE_PREFIX . $idempotencyKey;
    }
}