<?php

namespace App\Dto;

#Ajouts de ma part
use App\Entity\Category;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[UniqueEntity(fields: ['label'], entityClass: Category::class)]
final readonly class CategoryInput
{
    public function __construct(
        #[Assert\NotBlank(normalizer: 'trim')]
        #[Assert\Length(max: 50)]
        public string $label,
    ) {
    }
}
