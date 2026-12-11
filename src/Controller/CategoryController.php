<?php

namespace App\Controller;

use App\Dto\CategoryInput;
use App\Entity\Category;
use App\Repository\CategoryRepository;
use Doctrine\DBAL\Exception\ConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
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

    #[Route('/{id<\d+>}', name: 'update', methods: ['PATCH'])]
    public function replace(Category $category, #[MapRequestPayload] CategoryInput $input, EntityManagerInterface $em): JsonResponse
    {
        if (null !== $category->getId()) {
        $category->setLabel($input->label); }
        $em->flush();

        return $this->json($category, context: ['groups' => ['category:item']]);
    }

    #[Route('/{id<\d+>}', name: 'delete', methods: ['DELETE'])]
    public function delete(Category $category, EntityManagerInterface $em): JsonResponse
    {
        try {
            $em->remove($category);
            $em->flush();
            return $this->json(null, Response::HTTP_NO_CONTENT);
        } catch (ConstraintViolationException $e) {
            return $this->json(
                ['error' => 'Impossible de supprimer une catégorie qui contient encore des produits.'],
                Response::HTTP_CONFLICT
            );
        }
    }

}
