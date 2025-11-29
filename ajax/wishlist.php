<?php
require_once '../config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

$userId = $_SESSION['user_id'];
$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'add':
        $productId = (int)($_GET['product_id'] ?? $_POST['product_id'] ?? 0);

        if ($productId <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
            exit();
        }

        try {
            addToWishlist($db, $userId, $productId);
            $count = getWishlistCount($db, $userId);
            echo json_encode(['success' => true, 'message' => 'Added to wishlist', 'wishlist_count' => $count]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error adding to wishlist']);
        }
        break;

    case 'remove':
        $productId = (int)($_GET['product_id'] ?? $_POST['product_id'] ?? 0);

        if ($productId <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
            exit();
        }

        try {
            removeFromWishlist($db, $userId, $productId);
            $count = getWishlistCount($db, $userId);
            echo json_encode(['success' => true, 'message' => 'Removed from wishlist', 'wishlist_count' => $count]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error removing from wishlist']);
        }
        break;

    case 'get':
        try {
            $wishlistItems = getWishlistItems($db, $userId);
            echo json_encode([
                'success' => true,
                'items' => $wishlistItems,
                'count' => count($wishlistItems)
            ]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error getting wishlist']);
        }
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}
?>
