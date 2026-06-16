<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

class Product
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        $stmt = $this->db->query(
            "SELECT * FROM productos ORDER BY id DESC"
        );

        return $stmt->fetchAll();
    }

    public function create(array $data): bool
    {
        $sql = "INSERT INTO productos
                (codigo, producto, precio, cantidad)
                VALUES
                (:codigo, :producto, :precio, :cantidad)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute($data);
    }

    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE productos
                SET codigo=:codigo,
                    producto=:producto,
                    precio=:precio,
                    cantidad=:cantidad
                WHERE id=:id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            ...$data
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare(
            "DELETE FROM productos WHERE id=:id"
        );

        return $stmt->execute([
            'id' => $id
        ]);
    }
}