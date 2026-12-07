<?php

namespace App\Dto;

final readonly class ProductInput
{
    public function __construct(
        public string $reference,
        public string $name,
        public float $unitPrice,
    ) {
    }
}
