<?php

namespace App\Dto;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class CategoryInput
{
    public function __construct(
        #[Assert\NotBlank(allowNull: true, normalizer: 'trim')]
        #[Assert\Length(max: 50)]
        public string $label,
    ) {
    }
}
