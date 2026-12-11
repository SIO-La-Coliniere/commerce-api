<?php

namespace App\Dto;

use App\Entity\Category;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;
final readonly class CategoryInput
{
    public function __construct(
        #[Assert\Length(max: 50)]
        #[Assert\NotBlank(normalizer: 'trim')]
        public string $label,


    ) {
    }
}
