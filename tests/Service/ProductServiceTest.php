<?php

namespace App\Tests\Service;

use App\DTO\ProductInputDTO;
use App\Entity\Product;
use App\Service\ProductService;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;

final class ProductServiceTest extends TestCase
{
    public function testCreateProduct(): void
    {
        $entityManager = $this->createMock(EntityManagerInterface::class);

        $entityManager->expects($this->once())
            ->method('persist')
            ->with($this->isInstanceOf(Product::class));

        $entityManager->expects($this->once())
            ->method('flush');

        $service = new ProductService($entityManager);

        $dto = new ProductInputDTO(
            name: 'Test product',
            price: 100.5,
            status: 'active'
        );

        $product = $service->create($dto);

        $this->assertInstanceOf(Product::class, $product);
        $this->assertSame('Test product', $product->getName());
        $this->assertSame(100.5, $product->getPrice());
        $this->assertSame('active', $product->getStatus());
    }

    public function testUpdateProduct(): void
    {
        $entityManager = $this->createMock(EntityManagerInterface::class);

        $entityManager->expects($this->once())
            ->method('flush');

        $service = new ProductService($entityManager);

        $product = new Product();
        $product->setName('Old');
        $product->setPrice(10);
        $product->setStatus('inactive');

        $dto = new ProductInputDTO(
            name: 'New',
            price: 20,
            status: 'active'
        );

        $updatedProduct = $service->update($product, $dto);

        $this->assertSame('New', $updatedProduct->getName());
        $this->assertSame(20.0, $updatedProduct->getPrice());
        $this->assertSame('active', $updatedProduct->getStatus());
    }
}
