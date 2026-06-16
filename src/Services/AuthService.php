<?php

declare(strict_types=1);

namespace App\Services;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Throwable;

class AuthService
{
    private string $secret;

    public function __construct(array $config)
    {
        $this->secret = $config['jwt_secret'];
    }

    public function generateToken(array $user): string
    {
        $payload = [
            'iat' => time(),
            'exp' => time() + 3600,
            'user' => $user
        ];

        return JWT::encode(
            $payload,
            $this->secret,
            'HS256'
        );
    }

    public function validateToken(string $token): ?object
    {
        try {
            return JWT::decode(
                $token,
                new Key($this->secret, 'HS256')
            );
        } catch (Throwable $e) {
            return null;
        }
    }
}