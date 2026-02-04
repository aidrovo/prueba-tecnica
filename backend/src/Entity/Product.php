<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
class Product
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    private string $name;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    #[ORM\Column]
    #[Assert\Positive]
    private float $price;

    #[ORM\Column]
    #[Assert\PositiveOrZero]
    private int $stock;

    public function getId(): ?int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getDescription(): ?string { return $this->description; }
    public function getPrice(): float { return $this->price; }
    public function getStock(): int { return $this->stock; }

    public function setName(string $name): self { $this->name = $name; return $this; }
    public function setDescription(?string $d): self { $this->description = $d; return $this; }
    public function setPrice(float $price): self { $this->price = $price; return $this; }
    public function setStock(int $stock): self { $this->stock = $stock; return $this; }
}
