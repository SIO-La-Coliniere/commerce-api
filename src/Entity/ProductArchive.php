<?php

namespace App\Entity;

use App\Repository\ProductArchiveRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity(repositoryClass: ProductArchiveRepository::class, readOnly: true)]
class ProductArchive
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // Plain ids, not relations: the product no longer exists.
    #[ORM\Column]
    private int $productId;

    #[ORM\Column(length: 10)]
    private string $reference;

    #[ORM\Column(length: 100)]
    private string $name;

    #[ORM\Column]
    private float $unitPrice;

    #[ORM\Column]
    private int $stock;

    #[ORM\Column]
    private bool $active;

    #[ORM\Column(nullable: true)]
    private ?int $categoryId = null;

    #[ORM\Column(nullable: true)]
    private ?int $supplierId = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $deletedAt;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getProductId(): int
    {
        return $this->productId;
    }

    public function getReference(): string
    {
        return $this->reference;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getUnitPrice(): float
    {
        return $this->unitPrice;
    }

    public function getStock(): int
    {
        return $this->stock;
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public function getCategoryId(): ?int
    {
        return $this->categoryId;
    }

    public function getSupplierId(): ?int
    {
        return $this->supplierId;
    }

    public function getDeletedAt(): \DateTimeImmutable
    {
        return $this->deletedAt;
    }
}
