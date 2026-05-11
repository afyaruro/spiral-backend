<?php

namespace App\Presentation\Controller\User;

use App\Aplication\Services\User\DTOs\UserInputDto;
use App\Aplication\Services\User\UserService;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class UsuarioCreatedController extends AbstractController
{
    public function __construct(private UserService $userService) {}

    #[Route('/api/user', name: 'user_created', methods: ['POST'])]
    #[OA\Post(
        path: '/api/user',
        summary: 'Crear usuario',
        tags: ['User']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'usuario',   type: 'string', example: ''),
                new OA\Property(property: 'password',  type: 'string', example: ''),
                new OA\Property(property: 'device',    type: 'string', example: ''),
                new OA\Property(property: 'firstName', type: 'string', example: ''),
                new OA\Property(property: 'lastName',  type: 'string', example: ''),
                new OA\Property(property: 'telefono',  type: 'string', example: ''),
                new OA\Property(property: 'lang',  type: 'string', example: ''),
            ]
        )
    )]
   
    public function created(Request $request): JsonResponse
    {
        $body = json_decode($request->getContent(), true);
        $lang = $body['lang'] ?? 'es';

        $dto            = new UserInputDto();
        $dto->Usuario   = $body['usuario']   ?? '';
        $dto->Password  = $body['password']  ?? '';
        $dto->Device    = $body['device']    ?? '';
        $dto->FirstName = $body['firstName'] ?? '';
        $dto->LastName  = $body['lastName']  ?? '';
        $dto->Telefono  = $body['telefono']  ?? '';

        $resp = $this->userService->created($dto, $lang);

        return new JsonResponse([
            $resp
        ], $resp->StatusCode);

     
    }
}