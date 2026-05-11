<?php

namespace App\Aplication\Services\User\Utils;

class Permissions {

    public static function PermissionsUser() : array {
        return ['user'];
    }

    public static function PermissionsAdmin() : array {
        return ['all'];
    }
}