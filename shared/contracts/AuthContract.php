<?php

namespace Shared\Contracts;

interface AuthContract {
    public function validateToken(string $token): bool;
    public function getUserFromToken(string $token): array;
}
