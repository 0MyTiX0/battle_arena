<?php

namespace App\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use App\Entity\Sporty;
use OpenApi\Attributes as OA;
use Nelmio\ApiDocBundle\Annotation\Model;
use Nelmio\ApiDocBundle\Annotation\Security;

#[Route('/api/sporties', name: 'api_sporties')]
#[OA\Tag(name: 'Sporties')]
final class SportyApiController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private SerializerInterface $serializer,
        private ValidatorInterface $validator
    ) {}

    #[Route('/list', name: '_list', methods: ['GET'])]
    #[OA\Get(
        path: '/api/sporties/list',
        summary: 'Récupère la liste de tous les sportifs',
        tags: ['Sporties']
    )]
    #[OA\Response(
        response: 200,
        description: 'Liste des sportifs récupérée avec succès',
        content: new OA\JsonContent(
            type: 'array',
            items: new OA\Items(ref: new Model(type: Sporty::class, groups: ['sporty:read']))
        )
    )]
    public function list(): JsonResponse
    {
        $sporties = $this->entityManager->getRepository(Sporty::class)->findAll();
        return $this->json($sporties, 200, [], ['groups' => 'sporty:read']);
    }

    #[Route('', name: '_create', methods: ['POST'])]
    #[OA\Post(
        path: '/api/sporties',
        summary: 'Créer un nouveau sportif',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                ref: new Model(type: Sporty::class, groups: ['sporty:write'])
            )
        ),
        tags: ['Sporties']
    )]
    #[OA\Response(
        response: 201,
        description: 'Sportif créé avec succès',
        content: new OA\JsonContent(ref: new Model(type: Sporty::class, groups: ['sporty:read']))
    )]
    #[OA\Response(
        response: 400,
        description: 'Erreurs de validation'
    )]
    #[Security(name: 'Bearer')]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $sporty = $this->serializer->deserialize(
            $request->getContent(),
            Sporty::class,
            'json',
            ['groups' => 'sporty:write']
        );

        // Attribuer le créateur
        $sporty->setCreatedBy($this->getUser());

        // Validation
        $errors = $this->validator->validate($sporty);
        if (count($errors) > 0) {
            $errorMessages = [];
            foreach ($errors as $error) {
                $errorMessages[$error->getPropertyPath()] = $error->getMessage();
            }
            return $this->json(['errors' => $errorMessages], 400);
        }

        $this->entityManager->persist($sporty);
        $this->entityManager->flush();

        return $this->json($sporty, 201, [], ['groups' => 'sporty:read']);
    }

    #[Route('/{id}', name: '_update', methods: ['PUT'])]
    #[OA\Put(
        path: '/api/sporties/{id}',
        summary: 'Modifier un sportif existant',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                ref: new Model(type: Sporty::class, groups: ['sporty:write'])
            )
        ),
        tags: ['Sporties']
    )]
    #[OA\Parameter(
        name: 'id',
        in: 'path',
        required: true,
        description: 'ID du sportif',
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\Response(
        response: 200,
        description: 'Sportif modifié avec succès',
        content: new OA\JsonContent(ref: new Model(type: Sporty::class, groups: ['sporty:read']))
    )]
    #[OA\Response(
        response: 404,
        description: 'Sportif non trouvé'
    )]
    #[OA\Response(
        response: 403,
        description: 'Accès refusé - Vous devez être le créateur'
    )]
    #[Security(name: 'Bearer')]
    public function update(int $id, Request $request): JsonResponse
    {
        $sporty = $this->entityManager->getRepository(Sporty::class)->find($id);

        if (!$sporty) {
            return $this->json(['error' => 'Sporty not found'], 404);
        }

        // Vérifier les droits d'édition
        $this->denyAccessUnlessGranted('SPORTY_EDIT', $sporty);

        $data = json_decode($request->getContent(), true);

        // Mise à jour des propriétés
        if (isset($data['name'])) {
            $sporty->setName($data['name']);
        }
        if (isset($data['height'])) {
            $sporty->setHeight($data['height']);
        }
        if (isset($data['weight'])) {
            $sporty->setWeight($data['weight']);
        }
        if (isset($data['dateOfBirth'])) {
            $sporty->setDateOfBirth(new \DateTime($data['dateOfBirth']));
        }
        if (isset($data['description'])) {
            $sporty->setDescription($data['description']);
        }
        if (isset($data['shortDescription'])) {
            $sporty->setShortDescription($data['shortDescription']);
        }

        // Validation
        $errors = $this->validator->validate($sporty);
        if (count($errors) > 0) {
            $errorMessages = [];
            foreach ($errors as $error) {
                $errorMessages[$error->getPropertyPath()] = $error->getMessage();
            }
            return $this->json(['errors' => $errorMessages], 400);
        }

        $this->entityManager->flush();

        return $this->json($sporty, 200, [], ['groups' => 'sporty:read']);
    }

    #[Route('/{id}', name: '_delete', methods: ['DELETE'])]
    #[OA\Delete(
        path: '/api/sporties/{id}',
        summary: 'Supprimer un sportif',
        tags: ['Sporties']
    )]
    #[OA\Parameter(
        name: 'id',
        in: 'path',
        required: true,
        description: 'ID du sportif',
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\Response(
        response: 200,
        description: 'Sportif supprimé avec succès'
    )]
    #[OA\Response(
        response: 404,
        description: 'Sportif non trouvé'
    )]
    #[OA\Response(
        response: 403,
        description: 'Accès refusé - Vous devez être le créateur ou admin'
    )]
    #[Security(name: 'Bearer')]
    public function delete(int $id): JsonResponse
    {
        $sporty = $this->entityManager->getRepository(Sporty::class)->find($id);

        if (!$sporty) {
            return $this->json(['error' => 'Sporty not found'], 404);
        }

        // Vérifier les droits de suppression
        $this->denyAccessUnlessGranted('SPORTY_DELETE', $sporty);

        $this->entityManager->remove($sporty);
        $this->entityManager->flush();

        return $this->json(['message' => 'Sporty deleted successfully'], 200);
    }

    #[Route('/{id}', name: '_show', methods: ['GET'])]
    #[OA\Get(
        path: '/api/sporties/{id}',
        summary: 'Récupérer les détails d\'un sportif',
        tags: ['Sporties']
    )]
    #[OA\Parameter(
        name: 'id',
        in: 'path',
        required: true,
        description: 'ID du sportif',
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\Response(
        response: 200,
        description: 'Détails du sportif',
        content: new OA\JsonContent(ref: new Model(type: Sporty::class, groups: ['sporty:read']))
    )]
    #[OA\Response(
        response: 404,
        description: 'Sportif non trouvé'
    )]
    public function show(int $id): JsonResponse
    {
        $sporty = $this->entityManager->getRepository(Sporty::class)->find($id);

        if (!$sporty) {
            return $this->json(['error' => 'Sporty not found'], 404);
        }

        return $this->json($sporty, 200, [], ['groups' => 'sporty:read']);
    }
}
