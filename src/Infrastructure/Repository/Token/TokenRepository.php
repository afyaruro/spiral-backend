<?php

namespace App\Infrastructure\Repository\Token;

use App\Domain\Entity\ResponseEntity;
use App\Domain\Entity\TokenEntity;
use App\Domain\Ports\ITokenRepository;
use App\Infrastructure\Database\PdoConnection;
use App\Infrastructure\Repository\Token\Queries\CreatedTokenQuery;
use App\Infrastructure\Repository\Token\Queries\TokenFindActiveSessionsQuery;
use App\Infrastructure\Repository\Token\Queries\TokenFindByIdQuery;
use App\Infrastructure\Repository\Token\Queries\TokenInvalidateAllSessionsQuery;
use App\Infrastructure\Repository\Token\Queries\TokenInvalidateSessionQuery;
use PDO;
use Symfony\Contracts\Translation\TranslatorInterface;

class TokenRepository implements ITokenRepository
{
    private PDO $DB;
    private TranslatorInterface $_translator;

    public function __construct(PdoConnection $connection, TranslatorInterface $translator)
    {
        $this->DB = $connection->getConnection();
        $this->_translator = $translator;
    }


    public function created(TokenEntity $entity, string $lang): ResponseEntity
    {
        return  CreatedTokenQuery::new($entity, $this->DB, $lang, $this->_translator);
    }

    public function invalidateSession(int $sessionId, string $lang): ResponseEntity
    {
        return TokenInvalidateSessionQuery::InvalidateSession($sessionId, $lang, $this->DB, $this->_translator);
    }
    public function invalidateAllSessions(int $userId, string $lang): ResponseEntity
    {
        return TokenInvalidateAllSessionsQuery::InvalidateAllSessions($userId, $lang, $this->DB, $this->_translator);
    }
    public function findActiveSessions(int $userId, string $lang): ResponseEntity
    {
        return TokenFindActiveSessionsQuery::find($userId, $this->DB, $lang, $this->_translator);
    }

    public function findById(int $sessionId, string $lang): ResponseEntity
    {
        return  TokenFindByIdQuery::find($sessionId, $this->DB, $lang, $this->_translator);
    }
}
