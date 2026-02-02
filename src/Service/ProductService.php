<?php

namespace App\Service;

use App\DTO\ProductInputDTO;
use App\Entity\Product;
use Doctrine\ORM\EntityManagerInterface;

class ProductService
{
    public function __construct(
        private EntityManagerInterface $em
    ) {}

    public function create(ProductInputDTO $dto): Product
    {
        $product = new Product();
        $product->setName($dto->name);
        $product->setPrice($dto->price);
        $product->setStatus($dto->status ?? 'active');

        $this->em->persist($product);
        $this->em->flush();

        return $product;
    }

    public function update(Product $product, ProductInputDTO $dto): Product
    {
        if (isset($dto->name)) {
            $product->setName($dto->name);
        }

        if (isset($dto->price)) {
            $product->setPrice($dto->price);
        }

        if (isset($dto->status)) {
            $product->setStatus($dto->status);
        }

        $this->em->flush();

        return $product;
    }

    public function delete(Product $product): void
    {
        $this->em->remove($product);
        $this->em->flush();
    }
}
