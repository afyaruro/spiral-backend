<?php

namespace App\Infrastructure\Repository\Token\Queries;

use App\Domain\Entity\ResponseEntity;
use App\Domain\Entity\TokenEntity;
use PDO;
use Symfony\Contracts\Translation\TranslatorInterface;
use Throwable;

class TokenFindActiveSessionsQuery
{
    public static function find(int $userId, PDO $DB, string $lang, TranslatorInterface $translator): ResponseEntity
    {
        $response = new ResponseEntity();

        try {

            $stmt = $DB->prepare("
            SELECT * FROM refresh_tokens
            WHERE user_id = :user_id AND is_active = true
        ");

            $stmt->execute([
                'user_id' => $userId,
            ]);

            $data = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$data) {

                $response->Message = $translator->trans('token_find_active_session_query_not_found', [], 'token', $lang);
                $response->StatusCode = 404;

                return $response;
            }

            $entity = new TokenEntity();
            $entity->Id = (int)$data['id'];
            $entity->UserId = $data['user_id'];
            $entity->TokenHash = $data['token_hash'];
            $entity->Device = $data['device'];
            $entity->IsActive = $data['is_active'];
            $entity->CreatedAt = $data['created_at'];
            $entity->RevokedAt = $data['revoked_at'];

            $response->Message = $translator->trans('token_find_active_session_query_found', [], 'token', $lang);
            $response->StatusCode = 200;
            $response->IsError = false;
            $response->Data = $entity;

            return $response;
        } catch (Throwable $e) {

            $response->Message = $translator->trans('token_find_active_session_query_error', [], 'token', $lang);
            $response->StatusCode = 500;
            return $response;
        }
    }
}
