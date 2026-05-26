<?php

declare(strict_types=1);

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once __DIR__ . '/../../autoload.php';

use App\Config\Database;
use App\Models\Item;

try {
    $database = new Database();
    $db = $database->getConnection();

    $itemModel = new Item($db);

    $category_id = isset($_GET['category_id']) ? (int)$_GET['category_id'] : null;

    if ($category_id === null) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Category ID is required."]);
        exit;
    }

    $stmt = $itemModel->readByCategoryId($category_id);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($items)) {
        http_response_code(404);
        echo json_encode(["status" => "error", "message" => "No items found for this category."]);
        exit;
    }

    http_response_code(200);
    echo json_encode([
        "status" => "success",
        "data" => $items
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "An internal server error occurred."
    ]);
}
