<?php

namespace App\Controller\Api;

use App\DTO\ProductInputDTO;
use App\Entity\Product;
use App\Service\ProductService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/products')]
class ProductController extends AbstractController
{
    public function __construct(
        private readonly ProductService $productService
    ) {}

    #[Route('', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $dto = new ProductInputDTO(
            $data['name'] ?? null,
            $data['price'] ?? null,
            $data['status'] ?? null
        );

        $product = $this->productService->create($dto);

        return $this->json([
            'id' => $product->getId(),
        ], 201);
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(Product $product): JsonResponse
    {
        return $this->json([
            'id' => $product->getId(),
            'name' => $product->getName(),
            'price' => $product->getPrice(),
            'status' => $product->getStatus(),
            'createdAt' => $product->getCreatedAt()->format(DATE_ATOM),
        ]);
    }

    #[Route('/{id}', methods: ['PUT'])]
    public function update(Product $product, Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $dto = new ProductInputDTO(
            $data['name'] ?? null,
            $data['price'] ?? null,
            $data['status'] ?? null
        );

        $this->productService->update($product, $dto);

        return $this->json(['status' => 'updated']);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(Product $product): JsonResponse
    {
        $this->productService->delete($product);

        return $this->json(null, 204);
    }
}
