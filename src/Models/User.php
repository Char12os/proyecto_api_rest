<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

class User
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function create(string $usuario, string $password): bool
    {
        $hash = password_hash($password, PASSWORD_BCRYPT);

        $sql = "INSERT INTO usuarios (usuario, password)
                VALUES (:usuario, :password)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'usuario' => $usuario,
            'password' => $hash
        ]);
    }

    public function findByUsuario(string $usuario): ?array
    {
        $sql = "SELECT * FROM usuarios
                WHERE usuario = :usuario
                LIMIT 1";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'usuario' => $usuario
        ]);

        $user = $stmt->fetch();

        return $user ?: null;
    }
}