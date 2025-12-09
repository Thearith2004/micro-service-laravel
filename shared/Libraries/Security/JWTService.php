<?php

namespace Shared\Libraries\Security;


use Firebase\JWT\JWT;
use Firebase\JWT\Key;


class JWTService
{
    public static function encode(array $payload, string $privateKeyPath, string $algo = 'RS256'): string
    {
        $privateKey = file_get_contents($privateKeyPath);
        return JWT::encode($payload, $privateKey, $algo);
    }


    public static function decode(string $token, string $publicKeyPath, string $algo = 'RS256')
    {
        $publicKey = file_get_contents($publicKeyPath);
        return JWT::decode($token, new Key($publicKey, $algo));
    }
}
