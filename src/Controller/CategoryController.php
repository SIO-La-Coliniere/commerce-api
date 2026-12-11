<?php

namespace App\Controller;

use App\Dto\CategoryInput;
use App\Entity\Category;
use App\Repository\CategoryRepository;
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

    #[Route('/{id<\d+>}', name: 'category_update', methods: ['PATCH'])]
    public function edit (Category $category, EntityManagerInterface $em, #[MapRequestPayload] CategoryInput $input): JsonResponse
    {
        if(null !== $input->label) {
            $category->setLabel($input->label);
        }
        $em->flush();

        return $this->json($category, context: ['groups' => ['category:item']]);
    }

    #[Route('/{id<\d+>}', name: 'category_replace', methods: ['PUT'])]
    public function replace(Category $category, #[MapRequestPayload] CategoryInput $input,EntityManagerInterface $em): JsonResponse
    {
        $category->setLabel($input->label);
        $em->flush();
        return $this->json($category, context: ['groups' => ['category:item']]);
    }

    #[Route('/{id<\d+>}', name: 'delete', methods: ['DELETE'])]
    public function delete(Category $category, EntityManagerInterface $em): Response
    {
        $em->remove($category);
        $em->flush();
        return new Response(null, Response::HTTP_NO_CONTENT);
    }
}
