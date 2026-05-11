<?php

namespace App\Infrastructure\Security;

use App\Domain\Entity\ResponseEntity;
use App\Domain\Ports\IJwtService;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Throwable;

class JwtService implements IJwtService
{
    private string $secret;

    public function __construct()
    {
        $this->secret = $_ENV['JWT_SECRET'];
    }

    public function generate(array $payload): string
    {
        $payload['iat'] = time();

        $payload['exp'] = time() + 3600;

        return JWT::encode(
            $payload,
            $this->secret,
            'HS256'
        );
    }

    public function validate(string $token): ResponseEntity
    {
        $response = new ResponseEntity();
        try {

            $payload = JWT::decode($token, new Key($this->secret, 'HS256'));

            $response->IsError    = false;
            $response->StatusCode = 200;
            $response->Data       = $payload;
            return $response;
        } catch (Throwable $e) {
            $response->IsError    = true;
            $response->StatusCode = 401;
            $response->Message    = $e->getMessage();
            return $response;
        }
    }
}
