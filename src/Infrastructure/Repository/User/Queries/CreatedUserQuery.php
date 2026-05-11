<?php

namespace App\Infrastructure\Repository\User\Queries;

use App\Domain\Entity\ResponseEntity;
use App\Domain\Entity\UserEntity;
use PDO;
use Symfony\Contracts\Translation\TranslatorInterface;
use Throwable;

class CreatedUserQuery
{


    public static function new(UserEntity $entity, PDO $DB, string $lang, TranslatorInterface $translator): ResponseEntity
    {
        $response = new ResponseEntity();

        try {

            $stmt = $DB->prepare("
                INSERT INTO users (
                    usuario,
                    password_hash,
                    first_name,
                    last_name,
                    telefono,
                    permissions
                )
                VALUES (
                    :usuario,
                    :password_hash,
                    :first_name,
                    :last_name,
                    :telefono,
                    :permissions
                )
            ");

            $stmt->execute([
                'usuario' => $entity->Usuario,
                'password_hash' => $entity->PasswordHash,
                'first_name' => $entity->FirstName,
                'last_name' => $entity->LastName,
                'telefono' => $entity->Telefono,
                'permissions' => json_encode($entity->Permissions)
            ]);

            $entity->Id = $DB->lastInsertId();

            $response->Message = $translator->trans('created', [], 'user', $lang);
            $response->StatusCode = 201;
            $response->IsError = false;
            $response->Data = $entity;
            return $response;
        } catch (Throwable $e) {

            $response->Message = $translator->trans('create_error', [], 'user', $lang);
            $response->StatusCode = 500;
            return $response;
        }
    }
}
