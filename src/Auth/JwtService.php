<?php

namespace App\Auth;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

final class JwtService
{
    private string $secret;
    private int $ttl;
    private string $issuer;

    public function __construct()
    {
        $this->secret = $_ENV['JWT_SECRET'] ?? 'change-me';
        $this->ttl = (int)($_ENV['JWT_TTL'] ?? 3600);
        $this->issuer = $_ENV['JWT_ISSUER'] ?? 'books-api';
    }

    public function issue(int $userId, array $claims = []): string
    {
        $payload = [
            'sub' => $userId,
            'iat' => time(),
            'exp' => time() + $this->ttl,
            'iss' => $this->issuer,
        ];
        
        // Merge additional claims
        $payload = array_merge($payload, $claims);
        
        return JWT::encode($payload, $this->secret, 'HS256');
    }

    public function verify(string $token): array
    {
        $decoded = JWT::decode($token, new Key($this->secret, 'HS256'));
        return (array)$decoded;
    }

    public function ttl(): int
    {
        return $this->ttl;
    }
}