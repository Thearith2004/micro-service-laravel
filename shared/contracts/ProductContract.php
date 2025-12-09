<?php

namespace Shared\Contracts;

interface ProductContract {
    public function listProducts(): array;
    public function getProductById(string $id): array;
}
