<?php
namespace App\Domain\Entity;

use DateTime;

class TokenEntity {

    public int $Id;
    public int $UserId;
    public string $TokenHash;
    public string $Device;
    public bool $IsActive;
    public string $CreatedAt;
    public string $RevokedAt;

}