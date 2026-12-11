<?php

namespace App\Controller;

use App\Dto\CategoryInput;
use App\Entity\Category;
use App\Repository\CategoryRepository;
use Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/categories', name: 'api_category_')]
final class CategoryController extends AbstractController
{
    #[Route('', name: 'list', methods: ['GET'])]
    public function list(CategoryRepository $repository): JsonResponse
    {
        return $this->json($repository->findAll(), context: ['groups' => ['category:list']]);
    }

    #[Route('/{id<\d+>}', name: 'show', methods: ['GET'])]
    public function show(Category $category): JsonResponse
    {
        return $this->json($category, context: ['groups' => ['category:item', 'product:list']]);
    }

    #[Route('', name: 'create', methods: ['POST'])]
    public function create(#[MapRequestPayload] CategoryInput $input, EntityManagerInterface $em): JsonResponse
    {
        $category = (new Category())->setLabel($input->label);
        $em->persist($category);
        $em->flush();

        return $this->json(
            $category,
            Response::HTTP_CREATED,
            ['Location' => $this->generateUrl('api_category_show', ['id' => $category->getId()])],
            ['groups' => ['category:list']],
        );
    }

    #[Route('/{id<\d+>}', name: 'update', methods: ['PUT'])]
    public function update(Category $category, #[MapRequestPayload] CategoryInput $input, EntityManagerInterface $em): JsonResponse
    {
        $category->setLabel($input->label);
        $em->flush();

        return $this->json($category, context: ['groups' => ['category:list']]);
    }

    #[Route('/{id<\d+>}', name: 'delete', methods: ['DELETE'])]
    public function delete(Category $category, EntityManagerInterface $em): JsonResponse
    {
        $em->remove($category);

        try {
            $em->flush();
        } catch (ForeignKeyConstraintViolationException $e) {
            throw new ConflictHttpException('Cette catégorie contient des produits.');
        }

        return $this->json(null, Response::HTTP_NO_CONTENT);
    }
}
