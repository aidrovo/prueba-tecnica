<?php

namespace App\Controller;

use App\Entity\Order;
use App\Entity\OrderItem;
use App\Repository\OrderRepository;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/orders')]
class OrderController extends AbstractController
{
    #[Route('', methods: ['POST'])]
    public function create(
        Request $request,
        EntityManagerInterface $em,
        ProductRepository $productRepo
    ): JsonResponse {
        $customerId = (int)$request->headers->get('X-USER-ID');
        $data = json_decode($request->getContent(), true);

        $order = new Order();
        $order->setCustomerId($customerId);

        foreach ($data['items'] as $itemData) {
            $product = $productRepo->find($itemData['id']);

            if (!$product) {
                return $this->json(['message' => 'Product not found'], 404);
            }

            if ($product->getStock() < $itemData['quantity']) {
                return $this->json(['message' => 'Insufficient stock'], 400);
            }

            $product->setStock($product->getStock() - $itemData['quantity']);

            $orderItem = new OrderItem($product, $itemData['quantity']);
            $orderItem->setOrder($order);

            $order->addItem($orderItem);

            $em->persist($orderItem);
        }

        $em->persist($order);
        $em->flush();

        return $this->json($order, 201);
    }

    #[Route('/{id}', methods: ['GET'])]
    public function detail(
        int $id,
        Request $request,
        OrderRepository $repo
    ): JsonResponse {
        $order = $repo->find($id);

        if (!$order) {
            return $this->json(['message' => 'Order not found'], 404);
        }

        if ($order->getCustomerId() !== (int)$request->headers->get('X-USER-ID')) {
            return $this->json(['message' => 'Forbidden'], 403);
        }

        return $this->json($order);
    }

    #[Route('/{id}/checkout', methods: ['POST'])]
    public function checkout(
        int $id,
        Request $request,
        EntityManagerInterface $em,
        OrderRepository $repo
    ): JsonResponse {
        $order = $repo->find($id);

        if (!$order) {
            return $this->json(['message' => 'Order not found'], 404);
        }

        if ($order->getCustomerId() !== (int)$request->headers->get('X-USER-ID')) {
            return $this->json(['message' => 'Forbidden'], 403);
        }

        if ($order->getStatus() === Order::STATUS_PAID) {
            return $this->json(['message' => 'Order already paid'], 400);
        }

        $order->setStatus(Order::STATUS_PAID);
        $em->flush();

        return $this->json([
            'message' => 'Payment successful',
            'orderId' => $order->getId()
        ]);
    }
}
