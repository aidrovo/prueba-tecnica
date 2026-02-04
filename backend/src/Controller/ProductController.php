<?php

namespace App\Controller;

use App\Entity\Product;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/products')]
class ProductController extends AbstractController
{
    #[Route('', methods: ['GET'])]
    public function list(Request $request, ProductRepository $repo): JsonResponse
    {
        $search = $request->query->get('search');
        $page   = max(1, (int)$request->query->get('page', 1));
        $limit  = 10;

        $products = $repo->findPaginated($search, $page, $limit);

        return $this->json($products);
    }

    #[Route('', methods: ['POST'])]
    public function create(
        Request $request,
        EntityManagerInterface $em,
        ValidatorInterface $validator
    ): JsonResponse {
        if ($request->headers->get('X-ROLE') !== 'ADMIN') {
            return $this->json(['message' => 'Forbidden'], 403);
        }

        $data = json_decode($request->getContent(), true);

        $product = new Product();
        $product->setName($data['name'] ?? '');
        $product->setDescription($data['description'] ?? null);
        $product->setPrice($data['price'] ?? 0);
        $product->setStock($data['stock'] ?? 0);

        $errors = $validator->validate($product);
        if (count($errors) > 0) {
            return $this->json((string)$errors, 400);
        }

        $em->persist($product);
        $em->flush();

        return $this->json($product, 201);
    }
}
