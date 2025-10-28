<?php
namespace App\Application;

interface IdempotencyCache
{
    public function has(string $key): bool;
    public function put(string $key, string $value, int $ttlSeconds = 3600): void;
}
