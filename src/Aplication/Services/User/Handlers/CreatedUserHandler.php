<?php

namespace App\Aplication\Services\User\Handlers;

use App\Aplication\Services\User\DTOs\UserInputDto;
use App\Aplication\Services\User\DTOs\UserOutputDto;
use App\Aplication\Services\User\Utils\Permissions;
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

class CreatedUserHandler
{

    private IUserRepository $_userRepo;
    private ITokenRepository $_tokenRepo;
    private IJwtService $_jwtRepo;
    private TranslatorInterface $_translator;
    private ITransactionManager $_transactionManager;


    public function __construct(IUserRepository $userRepo, ITokenRepository $tokenRepo, IJwtService $jwtRepo, TranslatorInterface $translator, ITransactionManager $transactionManager)
    {
        $this->_userRepo  = $userRepo;
        $this->_tokenRepo = $tokenRepo;
        $this->_jwtRepo   = $jwtRepo;
        $this->_translator = $translator;
        $this->_transactionManager = $transactionManager;
    }

    public function Created(UserInputDto $dto, string $lang): ResponseEntity
    {

        //la falta el correo con el codigo de verificacion
        return $this->_transactionManager->run(function () use ($dto, $lang) {
            $response = new ResponseEntity();
            try {

                $dto->Usuario = strtoupper($dto->Usuario);

                $validations = $this->Validation($dto, $lang);

                if ($validations->IsError) {
                    $this->_transactionManager->rollBack();
                    return $validations;
                }

                $entity               = new UserEntity();
                $entity->Usuario      = $dto->Usuario;
                $entity->PasswordHash = password_hash($dto->Password, PASSWORD_BCRYPT);
                $entity->FirstName    = $dto->FirstName;
                $entity->LastName     = $dto->LastName;
                $entity->Telefono     = $dto->Telefono;
                $entity->Permissions  = Permissions::PermissionsUser();

                $respUser = $this->_userRepo->created($entity, $lang);

                if ($respUser->IsError) {
                    $this->_transactionManager->rollBack();
                    return $respUser;
                }

                /** @var UserEntity $user */
                $user = $respUser->Data;

                $tokenEntity            = new TokenEntity();
                $tokenEntity->UserId    = $user->Id;
                $refrehsToken           = bin2hex(random_bytes(64));
                $tokenEntity->TokenHash = hash('sha256', $refrehsToken);
                $tokenEntity->IsActive  = true;
                $tokenEntity->CreatedAt = ( new DateTime('now', new DateTimeZone('UTC')))->format('Y-m-d H:i:s');
                $tokenEntity->RevokedAt = "";
                $tokenEntity->Device = $dto->Device;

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

                $response->Message    = $this->_translator->trans('created', [], 'user', $lang);
                $response->StatusCode = 201;
                $response->IsError    = false;
                $response->Data       = new UserOutputDto($user, $accessToken, $refrehsToken);

                $this->_transactionManager->commit();
                return $response;
            } catch (Throwable $e) {

                $this->_transactionManager->rollBack();
                $response->Message    = $this->_translator->trans('create_error', [], 'user', $lang);
                $response->StatusCode = 500;
                $response->IsError    = true;
                $response->Data  = null;
                return $response;
            }
        });
    }

    public function Validation(UserInputDto $dto, string $lang): ResponseEntity
    {
        $response = new ResponseEntity();
        if (empty($dto->Usuario) || !filter_var($dto->Usuario, FILTER_VALIDATE_EMAIL)) {
            $response->Message    = $this->_translator->trans('usuario_invalid_email', [], 'user', $lang);
            $response->StatusCode = 400;
            $response->IsError    = true;
            return $response;
        }

        if (strlen($dto->Password) < 8) {
            $response->Message    = $this->_translator->trans('password_too_short', [], 'user', $lang);
            $response->StatusCode = 400;
            $response->IsError    = true;
            return $response;
        }

        if (!preg_match('/[A-Z]/', $dto->Password) || !preg_match('/[0-9]/', $dto->Password)) {
            $response->Message    = $this->_translator->trans('password_weak', [], 'user', $lang);
            $response->StatusCode = 400;
            $response->IsError    = true;
            return $response;
        }

        if (empty($dto->Device)) {
            $response->Message    = $this->_translator->trans('device_required', [], 'user', $lang);
            $response->StatusCode = 400;
            $response->IsError    = true;
            return $response;
        }

        if (empty($dto->FirstName)) {
            $response->Message    = $this->_translator->trans('firstname_required', [], 'user', $lang);
            $response->StatusCode = 400;
            $response->IsError    = true;
            return $response;
        }

        if (empty($dto->LastName)) {
            $response->Message    = $this->_translator->trans('lastname_required', [], 'user', $lang);
            $response->StatusCode = 400;
            $response->IsError    = true;
            return $response;
        }

        if (empty($dto->Telefono)) {
            $response->Message    = $this->_translator->trans('telefono_required', [], 'user', $lang);
            $response->StatusCode = 400;
            $response->IsError    = true;
            return $response;
        }

        $existUser = $this->_userRepo->find($dto->Usuario, $lang);

        if ($existUser->IsError) {
            return $existUser;
        }

        if ($existUser->Data !== null) {
            $response->Message  =  $this->_translator->trans('already_exists', [], 'user', $lang);
            $response->StatusCode = 409;
            return $response;
        }

        $response->StatusCode = 200;
        $response->Message = "ok";
        $response->IsError = false;

        return $response;
    }
}
