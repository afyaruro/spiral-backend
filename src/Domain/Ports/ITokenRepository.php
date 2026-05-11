<?php

namespace App\Domain\Ports;

use App\Domain\Entity\ResponseEntity;
use App\Domain\Entity\TokenEntity;

interface ITokenRepository{

    public function created(TokenEntity $entity, string $lang): ResponseEntity; 
    public function invalidateSession(int $sessionId, string $lang): ResponseEntity; 
    public function invalidateAllSessions(int $userId, string $lang): ResponseEntity; 
    public function findActiveSessions(int $userId, string $lang): ResponseEntity; 
    public function findById(int $sessionId, string $lang): ResponseEntity; 


}