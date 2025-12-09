<?php

namespace Shared\DTO;

class UserDTO {
    public string $id;
    public string $email;
    public string $name;

    public function __construct(array $data) {
        $this->id = $data['id'] ?? '';
        $this->email = $data['email'] ?? '';
        $this->name = $data['name'] ?? '';
    }
}
