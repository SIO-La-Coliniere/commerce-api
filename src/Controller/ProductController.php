<?php

namespace App\Controller;

use App\Dto\ProductInput;
use App\Entity\Category;
use App\Entity\Product;
use App\Repository\CategoryRepository;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api', name: 'api_')]
final class ProductController extends AbstractController
{
    #[Route('/products', name: 'product_list', methods: ['GET'])]
    public function list(ProductRepository $repository): JsonResponse
    {
        return $this->json($repository->findAll(), context: ['groups' => ['product:list']]);
    }

    #[Route('/products/{id<\d+>}', name: 'product_show', methods: ['GET'])]
    public function show(Product $product): JsonResponse
    {
        return $this->json($product, context: ['groups' => ['product:item']]);
    }

    #[Route('/products/{reference<P-\d{3}>}', name: 'product_show_reference', methods: ['GET'])]
    public function showByReference(
        #[MapEntity(mapping: ['reference' => 'reference'])] Product $product,
    ): JsonResponse {
        return $this->json($this->summarize($product));
    }

    #[Route('/categories/{id<\d+>}/products', name: 'category_products', methods: ['GET'])]
    public function byCategory(Category $category, ProductRepository $repository): JsonResponse
    {
        $products = $repository->findBy(['category' => $category], ['name' => 'ASC']);

        return $this->json(array_map($this->summarize(...), $products));
    }

    private function summarize(Product $product): array
    {
        return [
            'id' => $product->getId(),
            'name' => $product->getName(),
            'unitPrice' => $product->getUnitPrice(),
            'url' => $this->generateUrl('api_product_show', ['id' => $product->getId()]),
        ];
    }

    #[Route('/products', name: 'product_create', methods: ['POST'])]
    public function create(#[MapRequestPayload] ProductInput $input, CategoryRepository $categories, EntityManagerInterface $em): JsonResponse
    {
        $category = $categories->find($input->categoryId)
            ?? throw new UnprocessableEntityHttpException('Unknown category.');

        $product = (new Product())
            ->setReference($input->reference)
            ->setName($input->name)
            ->setUnitPrice($input->unitPrice)
            ->setStock(0)
            ->setActive(false)
            ->setCategory($category);

        $em->persist($product);
        $em->flush();

        return $this->json(
            $product,
            Response::HTTP_CREATED,
            ['Location' => $this->generateUrl('api_product_show', ['id' => $product->getId()])],
            ['groups' => ['product:item']],
        );
    }

    #[Route('/products/{id}', name: 'product_delete', methods: ['DELETE'])]
    public function delete(Product $product, EntityManagerInterface $em): JsonResponse
    {
        $em->remove($product);
        $em->flush();
        return $this->json(null);
    }
}
