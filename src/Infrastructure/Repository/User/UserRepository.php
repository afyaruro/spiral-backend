<?php

namespace App\Infrastructure\Repository\User;

use App\Domain\Entity\ResponseEntity;
use App\Domain\Entity\UserEntity;
use App\Domain\Ports\IUserRepository;
use App\Infrastructure\Database\PdoConnection;
use App\Infrastructure\Repository\User\Queries\CreatedUserQuery;
use App\Infrastructure\Repository\User\Queries\FindUserQuery;
use PDO;
use Symfony\Contracts\Translation\TranslatorInterface;

class UserRepository implements IUserRepository
{

    private PDO $DB;
    private TranslatorInterface $_translator;

    public function __construct(PdoConnection $connection, TranslatorInterface $translator)
    {
        $this->DB = $connection->getConnection();
        $this->_translator = $translator;
    }

    public function created(UserEntity $entity, string $lang): ResponseEntity
    {
        return CreatedUserQuery::new($entity, $this->DB, $lang, $this->_translator);
    }

    public function find(string $user, string $lang): ResponseEntity
    {
        return FindUserQuery::find($user, $this->DB, $lang, $this->_translator);
    }
}
