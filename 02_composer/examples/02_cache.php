<?php

/**
 * Пункт 2 ТЗ: Кеш в памяти для временного хранения сложных запросов к БД
 * Пакеты: symfony/cache + predis/predis
 */

require_once __DIR__ . '/../vendor/autoload.php';

use Symfony\Component\Cache\Adapter\RedisAdapter;
use Symfony\Contracts\Cache\ItemInterface;
use Predis\Client as PredisClient;

// Подключение к Redis через клиент Predis
$redisClient = new PredisClient('redis://127.0.0.1:6379');
$cache = new RedisAdapter($redisClient);

$cacheKey = 'top_popular_products_2026';

// Выполнение тяжелого запроса с автоматическим кешированием на 3600 секунд (1 час)
$products = $cache->get($cacheKey, function (ItemInterface $item) {
    $item->expiresAfter(3600);

    echo "Запрос выполняется к базе данных (промах кеша)...\n";
    // Имитация тяжелого запроса к БД с агрегацией продаж
    return [
        ['id' => 101, 'name' => 'Смартфон Alpha', 'views' => 15420],
        ['id' => 102, 'name' => 'Беспроводные наушники Beta', 'views' => 9820],
    ];
});

echo "Результат получен из кеша/БД:\n";
print_r($products);
