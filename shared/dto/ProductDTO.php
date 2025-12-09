<?php

namespace Shared\DTO;

class ProductDTO {
    public string $id;
    public string $name;
    public float $price;

    public function __construct(array $data) {
        $this->id = $data['id'] ?? '';
        $this->name = $data['name'] ?? '';
        $this->price = (float)($data['price'] ?? 0);
    }
}
