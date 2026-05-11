<?php

namespace App\Aplication\Services\Auth\Handlers;

use App\Domain\Entity\ResponseEntity;
use App\Domain\Ports\IJwtService;
use App\Domain\Ports\ITokenRepository;
use Symfony\Contracts\Translation\TranslatorInterface;
use Throwable;

class ValidateAccestToken
{

    private IJwtService $_jwtRepo;
    private TranslatorInterface $_translator;
    private ITokenRepository $_tokenRepo;


    public function __construct(IJwtService $jwtRepo, TranslatorInterface $translator, ITokenRepository $tokenRepo)
    {
        $this->_jwtRepo   = $jwtRepo;
        $this->_translator = $translator;
        $this->_tokenRepo = $tokenRepo;
    }

    public function validate_token(string $token, array $permissions, string $lang): ResponseEntity
    {
        $response = new ResponseEntity();

        try {
            $token = str_replace('Bearer ', '', $token);

            if (empty($token)) {
                $response->Message    = $this->_translator->trans('token_required', [], 'auth', $lang);
                $response->StatusCode = 401;
                $response->IsError    = true;
                return $response;
            }

            $validToken = $this->_jwtRepo->validate($token);

            if ($validToken->IsError) {
                $response->Message    = $this->_translator->trans('token_invalid', [], 'auth', $lang);
                $response->StatusCode = 401;
                $response->IsError    = true;
                return $response;
            }

            $tokenPermissions = (array) $validToken->Data->permissions;
            $hasPermission    = !empty(array_intersect($permissions, $tokenPermissions));

            if (!$hasPermission) {
                $response->Message    = $this->_translator->trans('token_forbidden', [], 'auth', $lang);
                $response->StatusCode = 403;
                $response->IsError    = true;
                return $response;
            }

            $sessionId  = $validToken->Data->session_id;
            $sessionResp = $this->_tokenRepo->findById($sessionId, $lang);

            if ($sessionResp->IsError || $sessionResp->Data === null || !$sessionResp->Data->IsActive) {
                $response->Message    = $this->_translator->trans('session_closed', [], 'auth', $lang);
                $response->StatusCode = 401;
                $response->IsError    = true;
                return $response;
            }

            $response->IsError    = false;
            $response->StatusCode = 200;
            $response->Data       = $validToken->Data;
            return $response;
        } catch (Throwable $e) {
            $response->Message    = $this->_translator->trans('auth_error', [], 'auth', $lang);
            $response->StatusCode = 500;
            $response->IsError    = true;
            $response->Data  = null;
            return $response;
        }
    }
}
