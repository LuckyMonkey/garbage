<?php
declare(strict_types=1);

namespace Demo;

use PDO;

final class Database
{
    private ?PDO $pdo = null;

    public function pdo(): PDO
    {
        if ($this->pdo instanceof PDO) {
            return $this->pdo;
        }

        $pdo = new PDO(
            Config::dsn(),
            env('DB_USER', 'demo_stack'),
            env('DB_PASSWORD', 'demo_stack'),
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );

        $this->pdo = $pdo;

        return $pdo;
    }
}

