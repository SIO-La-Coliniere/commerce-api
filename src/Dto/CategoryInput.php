<?php

namespace App\Dto;

final readonly class CategoryInput
{
    public function __construct(
        public string $label,
    ) {
    }
}
