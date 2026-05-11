<?php

namespace App\Aplication\Services\Auth;

use App\Aplication\Services\Auth\Handlers\LoginHandler;
use App\Domain\Ports\IJwtService;
use App\Domain\Ports\ITokenRepository;
use App\Domain\Ports\ITransactionManager;
use App\Domain\Ports\IUserRepository;
use Symfony\Contracts\Translation\TranslatorInterface;

class AuthService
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

    public function login(string $usuario, string $password, string $device, string $lang) {
        $login = new LoginHandler($this->_translator, $this->_userRepo, $this->_tokenRepo, $this->_jwtRepo, $this->_transactionManager);
        return $login->login($usuario, $password, $device, $lang);
    }

    public function logout(string $token) {}

    public function logoutAll(string $token) {}

    public function refreshToken(string $token) {}

}
