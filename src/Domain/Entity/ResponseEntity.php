<?php

namespace App\Domain\Entity;

class ResponseEntity
{

    public bool $IsError;
    public string $Message;
    public int $StatusCode;
    public $Data;

    public function __construct()
    {
        $this->IsError = true;
        $this->Message = "";
        $this->StatusCode = 500;
        $this->Data = null;
    }

}
