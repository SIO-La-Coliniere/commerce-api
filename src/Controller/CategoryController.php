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

    #[Route('/{id}', name: 'delete', methods: ['DELETE'])]
    public function delete(?Category $category, EntityManagerInterface $em): JsonResponse
    {
        if ($category === null){
            return $this->json(["message" => "Category does not exist."], Response::HTTP_NOT_FOUND);
        }

        $em->remove($category);
        try {
            $em->flush();
        } catch (ForeignKeyConstraintViolationException) {
            return $this->json(
                ['message' => 'This category cannot be deleted because it is still in use.'],
                Response::HTTP_CONFLICT,
            );
        }
        return $this->json(null, Response::HTTP_NO_CONTENT);
    }

    #[Route('/{id}', name: 'modify', methods: ['PATCH'])] // vu que Category n'a qu'un attribut, on pourrait utiliser PUT à la place
    public function modify(#[MapRequestPayload] CategoryInput $categoryInput, ?Category $category, EntityManagerInterface $em): JsonResponse{
        if ($category === null){
            return $this->json(["message" => "Category does not exist."], Response::HTTP_NOT_FOUND);
        }
           $category->setLabel($categoryInput->label);
           $em->flush();
           return $this->json(Response::HTTP_OK);

    }

}
