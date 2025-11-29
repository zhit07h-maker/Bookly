<?php
require_once '../config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

if (!isLoggedIn() || getCurrentUser($db)['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$productId = (int)($_GET['id'] ?? 0);

if ($productId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
    exit();
}

try {
    $product = getProductById($db, $productId);
    if (!$product) {
        echo json_encode(['success' => false, 'message' => 'Product not found']);
    } else {
        echo json_encode(['success' => true, 'product' => $product]);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error fetching product']);
}
?>
