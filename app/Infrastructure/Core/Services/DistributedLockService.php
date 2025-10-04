<?php

namespace App\Infrastructure\Core\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Exception;

class DistributedLockService
{
    private const LOCK_PREFIX = 'lock:';
    private const DEFAULT_TTL = 30; // 30 seconds
    private const MAX_RETRIES = 3;
    private const RETRY_DELAY = 100; // milliseconds

    public function __construct(
        private int $defaultTtl = self::DEFAULT_TTL,
        private int $maxRetries = self::MAX_RETRIES,
        private int $retryDelay = self::RETRY_DELAY
    ) {}

    /**
     * Acquire a distributed lock
     */
    public function acquire(string $key, int $ttl = null): bool
    {
        $ttl = $ttl ?? $this->defaultTtl;
        $lockKey = $this->getLockKey($key);
        $lockValue = $this->generateLockValue();

        // Try to acquire lock with atomic operation
        $acquired = Cache::add($lockKey, $lockValue, $ttl);

        if ($acquired) {
            Log::debug('Lock acquired', ['key' => $key, 'ttl' => $ttl]);
        }

        return $acquired;
    }

    /**
     * Release a distributed lock
     */
    public function release(string $key): bool
    {
        $lockKey = $this->getLockKey($key);
        $released = Cache::forget($lockKey);

        if ($released) {
            Log::debug('Lock released', ['key' => $key]);
        }

        return $released;
    }

    /**
     * Execute a callback with distributed lock protection
     */
    public function executeWithLock(string $key, callable $callback, int $ttl = null): mixed
    {
        $retries = 0;
        
        while ($retries < $this->maxRetries) {
            if ($this->acquire($key, $ttl)) {
                try {
                    return $callback();
                } finally {
                    $this->release($key);
                }
            }

            $retries++;
            if ($retries < $this->maxRetries) {
                usleep($this->retryDelay * 1000); // Convert to microseconds
            }
        }

        throw new Exception("Failed to acquire lock for key: {$key} after {$this->maxRetries} retries");
    }

    /**
     * Check if a lock exists
     */
    public function exists(string $key): bool
    {
        return Cache::has($this->getLockKey($key));
    }

    /**
     * Extend lock TTL
     */
    public function extend(string $key, int $additionalTtl): bool
    {
        $lockKey = $this->getLockKey($key);
        
        if (!Cache::has($lockKey)) {
            return false;
        }

        $currentValue = Cache::get($lockKey);
        return Cache::put($lockKey, $currentValue, $additionalTtl);
    }

    /**
     * Get remaining TTL for a lock
     */
    public function getTtl(string $key): ?int
    {
        // TTL functionality would require Redis-specific implementation
        // For now, return null as it's not critical for basic locking
        return null;
    }

    private function getLockKey(string $key): string
    {
        return self::LOCK_PREFIX . $key;
    }

    private function generateLockValue(): string
    {
        return uniqid(gethostname() . '_', true);
    }
}