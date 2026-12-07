<?php

namespace App\Controller;

use App\Entity\Product;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/api/discovery', name: 'api_discovery_', format: 'json')]
final class DiscoveryController extends AbstractController
{
    public function __construct(
        private readonly ProductRepository $repository,
        private readonly EntityManagerInterface $em,
        private readonly SerializerInterface $serializer,
    ) {
    }

    #[Route('', name: 'index', methods: ['GET'])]
    #[Route('/ping', name: 'ping', methods: ['GET'])]
    public function ping(): JsonResponse
    {
        return $this->json(['status' => 'ok']);
    }

    #[Route('/hello/{name}', name: 'hello', methods: ['GET'])]
    public function hello(string $name = 'world'): JsonResponse
    {
        return $this->json(['message' => "Hello $name"]);
    }

    #[Route('/square/{number<\d+>}', name: 'square', methods: ['GET'])]
    public function square(int $number = 0): JsonResponse
    {
        return $this->json(['square' => $number * $number]);
    }

    #[Route('/link/{number<\d+>}', name: 'link', methods: ['GET'])]
    public function link(int $number = 0): JsonResponse
    {
        return $this->json(['url' => $this->generateUrl('api_discovery_square', ['number' => $number])]);
    }
}
