<?php

namespace App\Tests\Controller\Api;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class ProductControllerTest extends WebTestCase
{
    public function testCreateAndGetProduct(): void
    {
        $client = static::createClient();

        $client->request(
            'POST',
            '/api/products',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode([
                'name' => 'Test product',
                'price' => 100.50,
                'status' => 'active',
            ])
        );

        $this->assertResponseStatusCodeSame(201);

        $responseData = json_decode(
            $client->getResponse()->getContent(),
            true
        );

        $this->assertArrayHasKey('id', $responseData);
        $productId = $responseData['id'];

        $client->request('GET', '/api/products/' . $productId);

        $this->assertResponseIsSuccessful();

        $productData = json_decode(
            $client->getResponse()->getContent(),
            true
        );

        $this->assertSame('Test product', $productData['name']);
        $this->assertSame(100.50, $productData['price']);
        $this->assertSame('active', $productData['status']);
        $this->assertArrayHasKey('createdAt', $productData);
    }
}
