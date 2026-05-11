<?php

namespace App\Domain\Ports;

interface IJwtService
{
    public function generate(array $payload): string;

    public function validate(string $token): object;
}