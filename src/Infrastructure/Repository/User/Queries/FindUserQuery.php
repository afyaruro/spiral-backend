<?php

namespace App\Infrastructure\Repository\User\Queries;

use App\Domain\Entity\ResponseEntity;
use App\Domain\Entity\UserEntity;
use PDO;
use Symfony\Contracts\Translation\TranslatorInterface;
use Throwable;

class FindUserQuery
{

    public static function find(string $user, PDO $DB, string $lang, TranslatorInterface $translator): ResponseEntity
    {
        $response = new ResponseEntity();

        try {

            $stmt = $DB->prepare("
                SELECT * FROM users
                WHERE usuario = :usuario
            ");

            $stmt->execute([
                'usuario' => $user
            ]);

            $data = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$data) {

                $response->Message = $translator->trans('user_not_found', [], 'user', $lang);
                $response->StatusCode = 404;
                $response->IsError = false;

                return $response;
            }

            $entity = new UserEntity();
            $entity->Id = (int)$data['id'];
            $entity->Usuario = $data['usuario'];
            $entity->PasswordHash = $data['password_hash'];
            $entity->FirstName = $data['first_name'];
            $entity->LastName = $data['last_name'];
            $entity->Telefono = $data['telefono'];
            $entity->Permissions = json_decode($data['permissions'], true);

            $response->Message = $translator->trans('user_found', [], 'user', $lang);
            $response->StatusCode = 200;
            $response->IsError = false;
            $response->Data = $entity;

            return $response;
        } catch (Throwable $e) {

            $response->Message = $translator->trans('find_user_error', [], 'user', $lang);
            $response->StatusCode = 500;
            return $response;
        }
    }
}
