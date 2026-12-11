<?php

namespace App\Dto;

use App\Entity\Product;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[UniqueEntity(fields: ['reference'], entityClass: Product::class)]
final readonly class ProductInput
{
    public function __construct(
        #[Assert\NotBlank(normalizer: 'trim')]
        #[Assert\Regex('/^P-\d{3}$/D')]
        public string $reference,

        #[Assert\NotBlank(normalizer: 'trim')]
        #[Assert\Length(max: 100)]
        public string $name,

        #[Assert\Positive]
        #[Assert\LessThan(100000)]
        public float $unitPrice,

        #[Assert\Positive]
        public int $categoryId,
    ) {
    }
}
