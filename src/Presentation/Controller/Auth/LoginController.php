<?php

namespace App\Presentation\Controller\Auth;

use App\Aplication\Services\Auth\AuthService;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class LoginController extends AbstractController
{
    public function __construct(private AuthService $service) {}

    #[Route('/api/login', name: 'login', methods: ['POST'])]
    #[OA\Post(
        path: '/api/login',
        summary: 'Iniciar Sesión',
        tags: ['Auth']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'usuario',   type: 'string', example: ''),
                new OA\Property(property: 'password',  type: 'string', example: ''),
                new OA\Property(property: 'device',    type: 'string', example: ''),
                new OA\Property(property: 'lang',  type: 'string', example: ''),
            ]
        )
    )]
   
    public function login(Request $request): JsonResponse
    {
        $body = json_decode($request->getContent(), true);

        $usuario   = $body['usuario']   ?? '';
        $password  = $body['password']  ?? '';
        $device    = $body['device']    ?? '';
        $lang = $body['lang'] ?? 'es';

        $resp = $this->service->login($usuario, $password, $device, $lang);

        return new JsonResponse([
            $resp
        ], $resp->StatusCode);

     
    }
}