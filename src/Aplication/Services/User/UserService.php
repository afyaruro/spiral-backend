<?php

namespace App\Aplication\Services\User;

use App\Aplication\Services\Auth\Handlers\ValidateAccestToken;
use App\Aplication\Services\User\DTOs\UserAdminInputDto;
use App\Aplication\Services\User\DTOs\UserInputDto;
use App\Aplication\Services\User\Handlers\CreatedUserAdminHandler;
use App\Aplication\Services\User\Handlers\CreatedUserHandler;
use App\Domain\Entity\ResponseEntity;
use App\Domain\Ports\IJwtService;
use App\Domain\Ports\ITokenRepository;
use App\Domain\Ports\ITransactionManager;
use App\Domain\Ports\IUserRepository;
use Symfony\Contracts\Translation\TranslatorInterface;

class UserService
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

    public function created(UserInputDto $dto, string $lang): ResponseEntity
    {
        $function = new CreatedUserHandler($this->_userRepo, $this->_tokenRepo, $this->_jwtRepo, $this->_translator, $this->_transactionManager);
        return $function->Created($dto, $lang);
    }

    public function createdAdmin(UserAdminInputDto $dto, string $lang, string $token): ResponseEntity
    {
        $validate = new ValidateAccestToken($this->_jwtRepo, $this->_translator, $this->_tokenRepo);
        $validResp = $validate->validate_token($token, ['all'], $lang);

        if ($validResp->IsError) {
            return $validResp;
        }

        $function = new CreatedUserAdminHandler($this->_userRepo, $this->_translator, $this->_transactionManager);
        return $function->Created($dto, $lang);
    }


}
