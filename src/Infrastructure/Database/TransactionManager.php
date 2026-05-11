<?php

namespace App\Infrastructure\Database;

use App\Domain\Ports\ITransactionManager;
use PDO;

class TransactionManager implements ITransactionManager
{
    private PDO $DB;
    public function __construct(PdoConnection $connection) {
         $this->DB = $connection->getConnection();
    }

    public function run(callable $callback)
    {
        $this->DB->beginTransaction();
        $result = $callback();
        return $result;
    }

    public function commit(): void
    {
        $this->DB->commit();
    }

    public function rollback(): void
    {
        if ($this->DB->inTransaction()) {
            $this->DB->rollBack();
        }
    }


}
