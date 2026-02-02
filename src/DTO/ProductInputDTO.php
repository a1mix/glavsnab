<?php

namespace App\DTO;

class ProductInputDTO
{
    public function __construct(
        public readonly ?string $name,
        public readonly ?float $price,
        public readonly ?string $status
    ) {}
}