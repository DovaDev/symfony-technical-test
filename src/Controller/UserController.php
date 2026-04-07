<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\UserFormType;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/users', name: 'api_users_')]
class UserController extends AbstractController
{
    // GET /api/users - Listar todos los usuarios
    #[Route('', name: 'list', methods: ['GET'])]
    public function list(UserRepository $userRepository): JsonResponse
    {
        $users = $userRepository->findAll();

        return $this->json([
            'success' => true,
            'data' => $users
        ], Response::HTTP_OK);
    }

    // POST /api/users - Crear un nuevo usuario (USANDO FORM)
    #[Route('', name: 'create', methods: ['POST'])]
    public function create(
        Request $request,
        EntityManagerInterface $entityManager
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        $user = new User();

        $form = $this->createForm(UserFormType::class, $user);
        $form->submit($data);

        if (!$form->isValid()) {
            $errors = [];
            foreach ($form->getErrors(true) as $error) {
                $fieldName = $error->getOrigin()->getName();
                $errors[$fieldName] = $error->getMessage();
            }
            return $this->json([
                'success' => false,
                'errors' => $errors
            ], Response::HTTP_BAD_REQUEST);
        }

        $entityManager->persist($user);
        $entityManager->flush();

        return $this->json([
            'success' => true,
            'message' => 'Usuario creado exitosamente',
            'data' => $user
        ], Response::HTTP_CREATED);
    }

    // GET /api/users/{id} - Obtener detalles de un usuario
    #[Route('/{id}', name: 'show', methods: ['GET'])]
    public function show(User $user): JsonResponse
    {
        return $this->json([
            'success' => true,
            'data' => $user
        ], Response::HTTP_OK);
    }

    // PUT /api/users/{id} - Actualizar un usuario (USANDO FORM)
    #[Route('/{id}', name: 'update', methods: ['PUT'])]
    public function update(
        Request $request,
        User $user,
        EntityManagerInterface $entityManager
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        $form = $this->createForm(UserFormType::class, $user);
        $form->submit($data, false);

        if (!$form->isValid()) {
            $errors = [];
            foreach ($form->getErrors(true) as $error) {
                $fieldName = $error->getOrigin()->getName();
                $errors[$fieldName] = $error->getMessage();
            }
            return $this->json([
                'success' => false,
                'errors' => $errors
            ], Response::HTTP_BAD_REQUEST);
        }

        $entityManager->flush();

        return $this->json([
            'success' => true,
            'message' => 'Usuario actualizado exitosamente',
            'data' => $user
        ], Response::HTTP_OK);
    }

    // DELETE /api/users/{id} - Eliminar un usuario
    #[Route('/{id}', name: 'delete', methods: ['DELETE'])]
    public function delete(User $user, EntityManagerInterface $entityManager): JsonResponse
    {
        $entityManager->remove($user);
        $entityManager->flush();

        return $this->json([
            'success' => true,
            'message' => 'Usuario eliminado exitosamente'
        ], Response::HTTP_OK);
    }
}
