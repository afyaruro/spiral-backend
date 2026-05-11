<?php

namespace App\Presentation\Controller\User;

use App\Aplication\Services\User\DTOs\UserAdminInputDto;
use App\Aplication\Services\User\UserService;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class UsuarioCreatedAdminController extends AbstractController
{
    public function __construct(private UserService $userService) {}

    #[Route('/api/user/admin', name: 'user_created_by_admin', methods: ['POST'])]
    #[OA\Post(
        path: '/api/user/admin',
        summary: 'Crear usuario por el Administrador',
        tags: ['User']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'usuario',   type: 'string', example: ''),
                new OA\Property(property: 'password',  type: 'string', example: ''),
                new OA\Property(property: 'firstName', type: 'string', example: ''),
                new OA\Property(property: 'lastName',  type: 'string', example: ''),
                new OA\Property(property: 'telefono',  type: 'string', example: ''),
                new OA\Property(property: 'type',  type: 'string', example: ''),
                new OA\Property(property: 'lang',  type: 'string', example: ''),
            ]
        )
    )]

    public function created(Request $request): JsonResponse
    {
        $body = json_decode($request->getContent(), true);
        $lang = $body['lang'] ?? 'es';
        $tokenAuth = $request->headers->get('Authorization', '');
        $token = str_replace('Bearer ', '', $tokenAuth);

        $dto            = new UserAdminInputDto();
        $dto->Usuario   = $body['usuario']   ?? '';
        $dto->Password  = $body['password']  ?? '';
        $dto->FirstName = $body['firstName'] ?? '';
        $dto->LastName  = $body['lastName']  ?? '';
        $dto->Telefono  = $body['telefono']  ?? '';
        $dto->UserType  = $body['type']  ?? '';


        $resp = $this->userService->createdAdmin($dto, $lang, $token);

        return new JsonResponse([
            $resp
        ], $resp->StatusCode);
    }
}
