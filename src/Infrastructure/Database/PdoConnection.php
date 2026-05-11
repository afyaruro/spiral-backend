<?php

namespace App\Infrastructure\Database;

use PDO;

class PdoConnection
{
    private PDO $pdo;

    public function __construct()
    {
        $db       = $_ENV['DATABASE_DB'];
        $host     = $_ENV['DATABASE_HOST'];
        $user     = $_ENV['DATABASE_USER'];
        $password = $_ENV['DATABASE_PASSWORD'];
        $port     = $_ENV['DATABASE_PORT'];

        $this->pdo = new PDO(
            "mysql:host={$host};port={$port};dbname={$db};charset=utf8mb4",
            $user,
            $password
        );

        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function getConnection(): PDO
    {
        return $this->pdo;
    }

    
}
