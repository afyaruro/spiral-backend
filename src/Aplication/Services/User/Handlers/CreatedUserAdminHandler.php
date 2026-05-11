<?php

namespace App\Aplication\Services\User\Handlers;

use App\Aplication\Services\User\DTOs\UserAdminInputDto;
use App\Aplication\Services\User\Utils\Permissions;
use App\Domain\Entity\ResponseEntity;
use App\Domain\Entity\UserEntity;
use App\Domain\Ports\ITransactionManager;
use App\Domain\Ports\IUserRepository;
use Symfony\Contracts\Translation\TranslatorInterface;
use Throwable;

class CreatedUserAdminHandler
{

    private IUserRepository $_userRepo;
    private TranslatorInterface $_translator;
    private ITransactionManager $_transactionManager;


    public function __construct(IUserRepository $userRepo, TranslatorInterface $translator, ITransactionManager $transactionManager)
    {
        $this->_userRepo  = $userRepo;
        $this->_translator = $translator;
        $this->_transactionManager = $transactionManager;
    }

    public function Created(UserAdminInputDto $dto, string $lang): ResponseEntity
    {

        return $this->_transactionManager->run(function () use ($dto, $lang) {
            $response = new ResponseEntity();
            try {

                $dto->Usuario = strtoupper($dto->Usuario);
                $dto->UserType = strtoupper($dto->UserType);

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
                $entity->Permissions  = $dto->UserType == "ADMIN" ? Permissions::PermissionsAdmin() : Permissions::PermissionsUser();

                $respUser = $this->_userRepo->created($entity, $lang);

                if ($respUser->IsError) {
                    $this->_transactionManager->rollBack();
                    return $respUser;
                }

                /** @var UserEntity $user */
                $user = $respUser->Data;
                unset($user->PasswordHash);

                $response->Message    = $this->_translator->trans('created', [], 'user', $lang);
                $response->StatusCode = 201;
                $response->IsError    = false;
                $response->Data       = $user;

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

    public function Validation(UserAdminInputDto $dto, string $lang): ResponseEntity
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
