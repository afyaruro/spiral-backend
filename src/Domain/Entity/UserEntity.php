<?php
namespace App\Domain\Entity;
class UserEntity
{

    public int $Id;
    public string $Usuario;
    public string $PasswordHash;
    public string $FirstName;
    public string $LastName;
    public string $Telefono;
    public array $Permissions;
}
