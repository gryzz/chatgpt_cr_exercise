<?php
namespace App\Infra;

use App\Application\IdempotencyCache;

final class InMemoryIdempotencyCache implements IdempotencyCache
{
    /** @var array<string, array{value:string,expires:int}> */
    private array $store = [];

    public function has(string $key): bool
    {
        if (!isset($this->store[$key])) return false;
        if ($this->store[$key]['expires'] < time()) return false;
        return true;
    }

    public function put(string $key, string $value, int $ttlSeconds = 3600): void
    {
        $this->store[$key] = ['value' => $value, 'expires' => time() + $ttlSeconds];
    }
}
