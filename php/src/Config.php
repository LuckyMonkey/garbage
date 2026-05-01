<?php
declare(strict_types=1);

namespace Demo;

final class Config
{
    public static function dsn(): string
    {
        $host = env('DB_HOST', 'db');
        $port = env('DB_PORT', '5432');
        $name = env('DB_NAME', 'demo_stack');

        return sprintf('pgsql:host=%s;port=%s;dbname=%s', $host, $port, $name);
    }
}

