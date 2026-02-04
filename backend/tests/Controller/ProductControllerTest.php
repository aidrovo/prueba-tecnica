<?php
// backend/tests/Controller/ProductControllerTest.php
namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class ProductControllerTest extends WebTestCase
{
    public function testListProducts(): void
    {
        $client = static::createClient();
        $client->request('GET', '/products', [], [], [
            'HTTP_X-USER-ID' => '1',
            'HTTP_X-ROLE' => 'ADMIN',
        ]);

        $this->assertResponseIsSuccessful();
        $this->assertJson($client->getResponse()->getContent());
    }

    public function testCreateProduct(): void
    {
        $client = static::createClient();
        $client->request('POST', '/products', [], [], [
            'HTTP_X-USER-ID' => '1',
            'HTTP_X-ROLE' => 'ADMIN',
        ], json_encode([
            'name' => 'Producto de prueba',
            'price' => 100,
            'stock' => 10,
        ]));

        $this->assertResponseStatusCodeSame(201);
        $this->assertJson($client->getResponse()->getContent());
    }
}
