<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;
use App\Services\AuthService;

class AuthController
{
    private User $users;
    private AuthService $auth;

    public function __construct(
        User $users,
        AuthService $auth
    ) {
        $this->users = $users;
        $this->auth = $auth;
    }

    public function register(array $data): array
    {
        if (
            empty($data['usuario']) ||
            empty($data['password'])
        ) {
            return [
                'status' => 400,
                'data' => [
                    'error' => 'Datos incompletos'
                ]
            ];
        }

        $this->users->create(
            $data['usuario'],
            $data['password']
        );

        return [
            'status' => 201,
            'data' => [
                'message' => 'Usuario creado correctamente'
            ]
        ];
    }

    public function login(array $data): array
    {
        $user = $this->users->findByUsuario(
            $data['usuario'] ?? ''
        );

        if (
            !$user ||
            !password_verify(
                $data['password'] ?? '',
                $user['password']
            )
        ) {
            return [
                'status' => 401,
                'data' => [
                    'error' => 'Credenciales incorrectas'
                ]
            ];
        }

        $token = $this->auth->generateToken([
            'id' => $user['id'],
            'usuario' => $user['usuario']
        ]);

        return [
            'status' => 200,
            'data' => [
                'token' => $token
            ]
        ];
    }
}