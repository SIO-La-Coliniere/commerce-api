<?php

namespace App\Dto;

final readonly class CategoryInput
{
    public function __construct(
        #[Assert\NotBlank(normalize : 'trim')]
        #[Assert\Length(max: 50)]
        public string $label,
    ) {
    }
}
