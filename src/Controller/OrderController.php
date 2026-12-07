<?php

namespace App\Controller;

use App\Entity\Client;
use App\Entity\Order;
use App\Repository\ClientRepository;
use App\Repository\OrderItemRepository;
use App\Repository\OrderRepository;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/api/orders', name: 'api_order_', format: 'json')]
final class OrderController extends AbstractController
{
    public function __construct(
        private readonly OrderRepository $repository,
        private readonly EntityManagerInterface $em,
        private readonly SerializerInterface $serializer,
    ) {
    }

    #[Route('/{id<\d+>}', name: 'show', methods: ['GET'])]
    public function show(Order $order, OrderItemRepository $repository): JsonResponse
    {
        $lines = [];
        $total = 0.0;
        foreach ($repository->findBy(['order' => $order]) as $item) {
            $product = $item->getProduct();
            $lines[] = ['product' => $product->getName(), 'quantity' => $item->getQuantity(),
                'unitPrice' => $product->getUnitPrice()];
            $total += $item->getQuantity() * $product->getUnitPrice();
        }

        return $this->json([
            'id' => $order->getId(),
            'date' => $order->getOrderDate()->format('Y-m-d'),
            'status' => $order->getStatus(),
            'lines' => $lines,
            'total' => round($total, 2),
        ]);
    }

    #[Route('', name: 'list', methods: ['GET'])]
    public function list(OrderRepository $repository, #[MapQueryParameter] ?string $status = null):
    JsonResponse
    {
        if (null !== $status && !\in_array($status, Order::STATUSES, true)) {
            throw new BadRequestHttpException('Unknown status.');
        }
        $orders = $repository->findBy(null === $status ? [] : ['status' => $status], ['id' =>
            'ASC']);
        return $this->json(array_map(fn (Order $order) => [
            'id' => $order->getId(),
            'status' => $order->getStatus(),
            'url' => $this->generateUrl('api_order_show', ['id' => $order->getId()]),
        ], $orders));
    }


}
