<?php

namespace App\Controller;

use App\Dto\ClientInput;
use App\Entity\Client;
use App\Entity\Order;
use App\Repository\ClientRepository;
use App\Repository\OrderRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/api/clients', name: 'api_client_', format: 'json')]
final class ClientController extends AbstractController
{
    public function __construct(
        private readonly ClientRepository $repository,
        private readonly EntityManagerInterface $em,
        private readonly SerializerInterface $serializer,
    ) {
    }

    #[Route('', name: 'list', methods: ['GET'])]
    public function clients(): JsonResponse
    {
        $client = $this->repository->findBy([], ['lastName' => 'ASC', 'firstName' => 'ASC']);
        return $this->json(array_map($this->summarize(...), $client));
    }

    #[Route('/{id<\d+>}', name: 'show', methods: ['GET'])]
    public function show(Client $client): JsonResponse
    {
        return $this->json($this->summarize($client));
    }

    #[Route('/{id<\d+>}/orders', name: 'orders', methods: ['GET'])]
    public function clientOrders(Client $client, OrderRepository $orderRepository): JsonResponse
    {
        $orders = $orderRepository->findBy(['client' => $client], ['orderDate' => 'DESC']);

        return $this->json(array_map(fn (Order $order) =>
                                    [
                                        'id' => $order->getId(),
                                        'orderDate' => $order->getOrderDate()->format('Y-m-d H:i:s'),
                                        'status' => $order->getStatus(),
                                    ], $orders));
    }

    #[Route('', name: 'create', methods: ['POST'])]
    public function create(#[MapRequestPayload] ClientInput $input, EntityManagerInterface $em):
    JsonResponse
    {
        $client = (new Client())
            ->setFirstName($input->firstName)
            ->setLastName($input->lastName)
            ->setEmail($input->email)
            ->setCity($input->city);
        $em->persist($client);
        $em->flush();
        return $this->json(
            $this->summarize($client),
            Response::HTTP_CREATED,
            ['Location' => $this->generateUrl('api_client_show', ['id' => $client->getId()])],
        );
    }

    private function summarize(Client $client): array
    {
        return [
            'id' => $client->getId(),
            'firstName' => $client->getFirstName(),
            'lastName' => $client->getLastName(),
            'city' => $client->getCity(),
            'url' => $this->generateUrl('api_client_show', ['id' => $client->getId()]),
        ];
    }
}
