<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity]
#[ORM\Table(name: '`order`')]
class Order
{
    public const STATUS_CREATED = 'CREATED';
    public const STATUS_PAID = 'PAID';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private int $customerId;

    #[ORM\Column(length: 20)]
    private string $status = self::STATUS_CREATED;

    #[ORM\Column]
    private float $total = 0;

    #[ORM\OneToMany(mappedBy: 'order', targetEntity: OrderItem::class, cascade: ['persist'])]
    private Collection $items;

    public function __construct()
    {
        $this->items = new ArrayCollection();
    }

    public function addItem(OrderItem $item): void
    {
        $this->items->add($item);
        $this->total += $item->getSubtotal();
    }

    public function getId(): ?int { return $this->id; }
    public function getCustomerId(): int { return $this->customerId; }
    public function getItems(): Collection { return $this->items; }
    public function getTotal(): float { return $this->total; }
    public function getStatus(): string { return $this->status; }

    public function setCustomerId(int $id): void { $this->customerId = $id; }
    public function setStatus(string $status): void { $this->status = $status; }
}
