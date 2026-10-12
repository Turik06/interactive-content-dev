<?php

declare(strict_types=1);

namespace App\Cache;

use Symfony\Component\Cache\Adapter\RedisAdapter;
use Symfony\Contracts\Cache\ItemInterface;
use Predis\Client as PredisClient;

class CacheService
{
    private RedisAdapter $adapter;

    public function __construct(string $redisDsn = 'redis://localhost:6379')
    {
        $predis = new PredisClient($redisDsn);
        $this->adapter = new RedisAdapter($predis);
    }

    /**
     * Кеширование выполнения сложных запросов с заданным TTL
     */
    public function remember(string $key, int $ttlSeconds, callable $callback): mixed
    {
        return $this->adapter->get($key, function (ItemInterface $item) use ($ttlSeconds, $callback) {
            $item->expiresAfter($ttlSeconds);
            return $callback();
        });
    }

    public function delete(string $key): bool
    {
        return $this->adapter->deleteItem($key);
    }
}
