<?php

namespace App\Domain\Ports;

use App\Domain\Entity\UserEntity;
use App\Domain\Entity\ResponseEntity;

interface IUserRepository{

    public function created(UserEntity $entity, string $lang): ResponseEntity; 
    public function find(string $user, string $lang): ResponseEntity;


} 