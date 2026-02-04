<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class OrderItem
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Order::class, inversedBy: 'items')]
    private Order $order;

    #[ORM\ManyToOne]
    private Product $product;

    #[ORM\Column]
    private int $quantity;

    #[ORM\Column]
    private float $unitPrice;

    #[ORM\Column]
    private float $subtotal;

    public function __construct(Product $product, int $quantity)
    {
        $this->product = $product;
        $this->quantity = $quantity;
        $this->unitPrice = $product->getPrice();
        $this->subtotal = $this->unitPrice * $quantity;
    }

    public function setOrder(Order $order): void { $this->order = $order; }
    public function getSubtotal(): float { return $this->subtotal; }
}
