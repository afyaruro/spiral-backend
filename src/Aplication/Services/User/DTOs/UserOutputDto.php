<?php

namespace App\Aplication\Services\User\DTOs;

use App\Domain\Entity\UserEntity;

class UserOutputDto {
    public UserEntity $User;
    public string $AccessToken;
    public string $RefrehsToken;

    public function __construct(UserEntity $user, string $accessToken, string $refrehsToken)
    {
        $this->User = $user;
        $this->RefrehsToken = $refrehsToken;
        $this->AccessToken = $accessToken;
    }


}


// php bin/console cache:clear