<?php

namespace App\Infrastructure\Repository\Token\Queries;

use App\Domain\Entity\ResponseEntity;
use App\Domain\Entity\TokenEntity;
use PDO;
use Symfony\Contracts\Translation\TranslatorInterface;
use Throwable;

class CreatedTokenQuery
{

    public static function new(TokenEntity $entity, PDO $DB, string $lang, TranslatorInterface $translator): ResponseEntity
    {
        $response = new ResponseEntity();

        try {

            $stmt = $DB->prepare("
                INSERT INTO refresh_tokens  (
                    user_id,
                    token_hash,
                    device,
                    is_active,
                    created_at,
                    revoked_at
                )
                VALUES (
                    :user_id,
                    :token_hash,
                    :device,
                    :is_active,
                    :created_at,
                    :revoked_at
                )
            ");

            $stmt->execute([
                'user_id' => $entity->UserId,
                'token_hash' => $entity->TokenHash,
                'device' => $entity->Device,
                'is_active' => $entity->IsActive,
                'created_at' => $entity->CreatedAt,
                'revoked_at' => $entity->RevokedAt,
            ]);

            $entity->Id = $DB->lastInsertId();

            $response->Message = $translator->trans('token_created_query_success', [], 'token', $lang);
            $response->StatusCode = 201;
            $response->IsError = false;
            $response->Data = $entity;
            return $response;
        } catch (Throwable $e) {
            $response->Message = $translator->trans('token_create_query_error', [], 'token', $lang);
            $response->StatusCode = 500;
            return $response;
        }
    }
}
