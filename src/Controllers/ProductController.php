<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Product;

class ProductController
{
    private Product $products;

    public function __construct(Product $products)
    {
        $this->products = $products;
    }

    public function index(): array
    {
        return [
            'status' => 200,
            'data' => $this->products->getAll()
        ];
    }

    public function store(array $data): array
    {
        $this->products->create($data);

        return [
            'status' => 201,
            'data' => [
                'message' => 'Producto creado'
            ]
        ];
    }

    public function update(int $id, array $data): array
    {
        $this->products->update($id, $data);

        return [
            'status' => 200,
            'data' => [
                'message' => 'Producto actualizado'
            ]
        ];
    }

    public function destroy(int $id): array
    {
        $this->products->delete($id);

        return [
            'status' => 200,
            'data' => [
                'message' => 'Producto eliminado'
            ]
        ];
    }
}