<?php

namespace App\Aplication\Services\Auth\Handlers;

use App\Aplication\Services\User\DTOs\UserOutputDto;
use App\Domain\Entity\ResponseEntity;
use App\Domain\Entity\TokenEntity;
use App\Domain\Entity\UserEntity;
use App\Domain\Ports\IJwtService;
use App\Domain\Ports\ITokenRepository;
use App\Domain\Ports\ITransactionManager;
use App\Domain\Ports\IUserRepository;
use DateTime;
use DateTimeZone;
use Symfony\Contracts\Translation\TranslatorInterface;
use Throwable;

class LoginHandler
{
    private TranslatorInterface $_translator;
    private IUserRepository $_userRepo;
    private ITokenRepository $_tokenRepo;
    private IJwtService $_jwtRepo;
    private ITransactionManager $_transactionManager;

    public function __construct(TranslatorInterface $translator, IUserRepository $userRepo,  ITokenRepository $tokenRepo,  IJwtService $jwtRepo, ITransactionManager $transactionManager)
    {
        $this->_userRepo  = $userRepo;
        $this->_tokenRepo = $tokenRepo;
        $this->_jwtRepo   = $jwtRepo;
        $this->_translator = $translator;
        $this->_transactionManager = $transactionManager;
    }

    public function login(string $usuario, string $password, string $device, string $lang)
    {
        $response = new ResponseEntity();
        $usuario = strtoupper($usuario);

        try {

            return $this->_transactionManager->run(function () use ($usuario, $password, $device, $response, $lang) {
                $existResp = $this->_userRepo->find($usuario, $lang);
                if ($existResp->IsError || !$existResp->IsError && $existResp->Data == null) {
                    $this->_transactionManager->rollback();
                    return $existResp;
                }

                 /** @var UserEntity $user */
                $user = $existResp->Data;

                if (!password_verify($password, $user->PasswordHash)) {
                    $this->_transactionManager->rollback();
                    $response = new ResponseEntity();
                    $response->Message    = $this->_translator->trans('invalid_credentials', [], 'auth', $lang);
                    $response->StatusCode = 401;
                    $response->IsError    = true;
                    return $response;
                }

                $tokenEntity            = new TokenEntity();
                $tokenEntity->UserId    = $user->Id;
                $refrehsToken           = bin2hex(random_bytes(64));
                $tokenEntity->TokenHash = hash('sha256', $refrehsToken);
                $tokenEntity->IsActive  = true;
                $tokenEntity->CreatedAt = ( new DateTime('now', new DateTimeZone('UTC')))->format('Y-m-d H:i:s');
                $tokenEntity->RevokedAt = "";
                $tokenEntity->Device = $device;

                $respToken = $this->_tokenRepo->created($tokenEntity, $lang);

                /** @var TokenEntity $tokenEntity */
                $tokenEntity = $respToken->Data;

                if ($respToken->IsError) {
                    $this->_transactionManager->rollBack();
                    return $respToken;
                }

                $payload     = [
                    "sub"         => $user->Id,
                    "session_id" => $tokenEntity->Id,
                    "permissions" => $user->Permissions
                ];
                $accessToken = $this->_jwtRepo->generate($payload);
                unset($user->PasswordHash);

                $response->Message    = $this->_translator->trans('created', [], 'auth', $lang);
                $response->StatusCode = 201;
                $response->IsError    = false;
                $response->Data       = new UserOutputDto($user, $accessToken, $refrehsToken);

                $this->_transactionManager->commit();
                return $response;
            });
        } catch (Throwable $e) {
            $this->_transactionManager->rollBack();
            $response->Message    = $this->_translator->trans('auth_error', [], 'auth', $lang);
            $response->StatusCode = 500;
            $response->IsError    = true;
            $response->Data  = null;
            return $response;
        }
    }
}
