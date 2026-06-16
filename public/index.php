<?php

declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\ProductController;
use App\Models\Database;
use App\Models\Product;
use App\Models\User;
use App\Services\AuthService;

require_once __DIR__ . '/../vendor/autoload.php';

$config = require __DIR__ . '/../config/config.php';

header('Content-Type: application/json');

$db = (new Database($config))->getConnection();

$authService = new AuthService($config);

$authController = new AuthController(
    new User($db),
    $authService
);

$productController = new ProductController(
    new Product($db)
);

$route = $_GET['route'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

$input = json_decode(
    file_get_contents('php://input'),
    true
) ?? [];

function responseJson(int $status, array $data): void
{
    http_response_code($status);

    echo json_encode(
        $data,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
    );

    exit;
}

switch ($route) {

    case 'register':

        if ($method !== 'POST') {
            responseJson(405, [
                'error' => 'Método no permitido'
            ]);
        }

        $result = $authController->register($input);

        responseJson(
            $result['status'],
            $result['data']
        );

        break;

    case 'login':

        if ($method !== 'POST') {
            responseJson(405, [
                'error' => 'Método no permitido'
            ]);
        }

        $result = $authController->login($input);

        responseJson(
            $result['status'],
            $result['data']
        );

        break;

    case 'products':

        switch ($method) {

            case 'GET':

                $result = $productController->index();

                responseJson(
                    $result['status'],
                    $result['data']
                );

                break;

            case 'POST':

                $result = $productController->store(
                    $input
                );

                responseJson(
                    $result['status'],
                    $result['data']
                );

                break;

            case 'PUT':

                $id = (int)($_GET['id'] ?? 0);

                if ($id <= 0) {
                    responseJson(400, [
                        'error' => 'ID inválido'
                    ]);
                }

                $result = $productController->update(
                    $id,
                    $input
                );

                responseJson(
                    $result['status'],
                    $result['data']
                );

                break;

            case 'DELETE':

                $id = (int)($_GET['id'] ?? 0);

                if ($id <= 0) {
                    responseJson(400, [
                        'error' => 'ID inválido'
                    ]);
                }

                $result = $productController->destroy(
                    $id
                );

                responseJson(
                    $result['status'],
                    $result['data']
                );

                break;

            default:

                responseJson(405, [
                    'error' => 'Método no permitido'
                ]);
        }

        break;

    default:

        responseJson(404, [
            'error' => 'Ruta no encontrada'
        ]);
}