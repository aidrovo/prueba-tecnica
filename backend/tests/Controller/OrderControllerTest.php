<?php
// backend/tests/Controller/OrderControllerTest.php
namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class OrderControllerTest extends WebTestCase
{
    public function testCreateOrder(): void
    {
        $client = static::createClient();
        $client->request('POST', '/orders', [], [], [
            'HTTP_X-USER-ID' => '1',
            'HTTP_X-ROLE' => 'CLIENT',
        ], json_encode([
            'items' => [
                ['productId' => 1, 'quantity' => 2],
            ],
        ]));

        $this->assertResponseStatusCodeSame(201);
        $this->assertJson($client->getResponse()->getContent());
    }

    public function testViewOrderDetail(): void
    {
        $client = static::createClient();
        $client->request('GET', '/orders/1', [], [], [
            'HTTP_X-USER-ID' => '1',
            'HTTP_X-ROLE' => 'CLIENT',
        ]);

        $this->assertResponseIsSuccessful();
        $this->assertJson($client->getResponse()->getContent());
    }

    public function testCheckoutOrder(): void
    {
        $client = static::createClient();
        $client->request('POST', '/orders/1/checkout', [], [], [
            'HTTP_X-USER-ID' => '1',
            'HTTP_X-ROLE' => 'CLIENT',
        ]);

        $this->assertResponseIsSuccessful();
        $this->assertJson($client->getResponse()->getContent());
    }
}
