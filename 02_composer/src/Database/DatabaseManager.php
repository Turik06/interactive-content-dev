<?php

declare(strict_types=1);

namespace App\Database;

use Doctrine\DBAL\Connection;
use Doctrine\DBAL\DriverManager;

class DatabaseManager
{
    private Connection $connection;

    public function __construct(array $connectionParams)
    {
        $this->connection = DriverManager::getConnection($connectionParams);
    }

    public function getConnection(): Connection
    {
        return $this->connection;
    }

    public function findProductById(int $id): ?array
    {
        $queryBuilder = $this->connection->createQueryBuilder();
        $queryBuilder
            ->select('id', 'title', 'price', 'quantity')
            ->from('products')
            ->where('id = :id')
            ->setParameter('id', $id);

        $result = $queryBuilder->executeQuery()->fetchAssociative();

        return $result ?: null;
    }
}
