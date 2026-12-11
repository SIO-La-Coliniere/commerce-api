<?php

namespace App\Controller;

use App\Dto\ClientInput;
use App\Entity\Client;
use App\Entity\Order;
use App\Repository\ClientRepository;
use App\Repository\OrderRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

#[Route('/api/clients', name: 'api_client_', format: 'json')]
final class ClientController extends AbstractController
{
    public function __construct(
        private readonly ClientRepository $repository,
        private readonly EntityManagerInterface $em,
        private readonly SerializerInterface $serializer,
    ) {
    }

    // #[Route('', name: 'list', methods: ['GET'])]
    public function clients(): JsonResponse
    {
        $client = $this->repository->findBy([], ['lastName' => 'ASC', 'firstName' => 'ASC']);
        return $this->json(array_map($this->summarize(...), $client));
    }


    #[Route('', name: 'create', methods: ['POST'])]
    public function create(#[MapRequestPayload] ClientInput $input): JsonResponse
    {
        try {
            $client = new Client();
            $client->setFirstName($input->firstName);
            $client->setLastName($input->lastName);
            $client->setCity($input->city);
            $client->setEmail($input->email);

            $this->em->persist($client);
            $this->em->flush();

            return $this->json(
                $this->summarize($client),
                201,
                ['Location' => $this->generateUrl(
                    'api_client_show',
                    ['id' => $client->getId()],
                    UrlGeneratorInterface::ABSOLUTE_URL
                )]
            );
        } catch (UniqueConstraintViolationException $e) {
            throw new ConflictHttpException('Un client avec cette adresse e-mail existe déjà.', $e);
        }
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
