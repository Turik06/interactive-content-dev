<?php

/**
 * Пункт 1 ТЗ: Использование БД для хранения данных
 * Пакет: doctrine/dbal
 */

require_once __DIR__ . '/../vendor/autoload.php';

use Doctrine\DBAL\DriverManager;

$connectionParams = [
    'dbname'   => 'shop_db',
    'user'     => 'db_user',
    'password' => 'secret_password',
    'host'     => 'localhost',
    'driver'   => 'pdo_pgsql',
];

// Установка соединения с БД через DBAL
$conn = DriverManager::getConnection($connectionParams);

// Использование типизированного QueryBuilder для защиты от SQL-инъекций
$qb = $conn->createQueryBuilder();
$qb->select('id', 'name', 'price', 'stock')
   ->from('products')
   ->where('price <= :max_price')
   ->andWhere('stock > :min_stock')
   ->setParameter('max_price', 10000)
   ->setParameter('min_stock', 0);

echo "Сформированный SQL-запрос:\n" . $qb->getSQL() . "\n";
