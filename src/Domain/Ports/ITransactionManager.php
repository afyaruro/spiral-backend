<?php

namespace App\Domain\Ports;

interface ITransactionManager
{

    public function run(callable $callback);
    public function commit(): void;
    public function rollback(): void;
}
