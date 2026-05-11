<?php

namespace App\Infrastructure\Repository\Token\Queries;

use App\Domain\Entity\ResponseEntity;
use DateTime;
use DateTimeZone;
use PDO;
use Symfony\Contracts\Translation\TranslatorInterface;
use Throwable;

class TokenInvalidateAllSessionsQuery
{
    public static function InvalidateAllSessions(
        int $userId,
        string $lang,
        PDO $DB,
        TranslatorInterface $translator
    ): ResponseEntity {
        $response = new ResponseEntity();

        try {
            $stmt = $DB->prepare("
                UPDATE refresh_tokens
                SET
                    is_active = :is_active,
                    revoked_at = :revoked_at
                WHERE user_id = :user_id
                AND is_active = true
            ");

            $revoked_at = (
                new DateTime('now', new DateTimeZone('UTC'))
            )->format('Y-m-d H:i:s');

            $stmt->execute([
                'user_id' => $userId,
                'is_active' => false,
                'revoked_at' => $revoked_at
            ]);

            if ($stmt->rowCount() === 0) {
                $response->Message = $translator->trans(
                    'token_invalidate_all_sessions_query_not_found',
                    [],
                    'token',
                    $lang
                );

                $response->StatusCode = 404;
                $response->IsError = true;

                return $response;
            }

            $response->Message = $translator->trans(
                'token_invalidate_all_sessions_query_invalid',
                [],
                'token',
                $lang
            );

            $response->StatusCode = 200;
            $response->IsError = false;

            return $response;

        } catch (Throwable $e) {
            $response->Message = $translator->trans(
                'token_invalidate_all_sessions_query_error',
                [],
                'token',
                $lang
            );

            $response->StatusCode = 500;
            $response->IsError = true;

            return $response;
        }
    }
}