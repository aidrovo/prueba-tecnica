<?php

namespace App\DataFixtures;

use App\Entity\Product;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ProductFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $products = [
            ['Laptop', 1200, 10],
            ['Mouse', 25, 100],
            ['Teclado', 45, 50],
            ['Monitor', 300, 20],
            ['Auriculares', 80, 40],
        ];

        foreach ($products as [$name, $price, $stock]) {
            $product = new Product();
            $product->setName($name);
            $product->setPrice($price);
            $product->setStock($stock);

            $manager->persist($product);
        }

        $manager->flush();
    }
}
