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
        $quantity = (int)($_GET['quantity'] ?? $_POST['quantity'] ?? 1);

        if ($productId <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
            exit();
        }

        try {
            addToCart($db, $userId, $productId, $quantity);
            $count = getCartCount($db, $userId);
            echo json_encode(['success' => true, 'message' => 'Added to cart', 'cart_count' => $count]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error adding to cart']);
        }
        break;

    case 'remove':
        $productId = (int)($_GET['product_id'] ?? $_POST['product_id'] ?? 0);

        if ($productId <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
            exit();
        }

        try {
            removeFromCart($db, $userId, $productId);
            $count = getCartCount($db, $userId);
            echo json_encode(['success' => true, 'message' => 'Removed from cart', 'cart_count' => $count]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error removing from cart']);
        }
        break;

    case 'update':
        $productId = (int)($_POST['product_id'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 1);

        if ($productId <= 0 || $quantity < 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid data']);
            exit();
        }

        try {
            if ($quantity == 0) {
                removeFromCart($db, $userId, $productId);
            } else {
                // Update quantity
                $stmt = $db->prepare("UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?");
                $stmt->execute([$quantity, $userId, $productId]);
            }
            $count = getCartCount($db, $userId);
            echo json_encode(['success' => true, 'message' => 'Cart updated', 'cart_count' => $count]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error updating cart']);
        }
        break;

    case 'get':
        try {
            $cartItems = getCartItems($db, $userId);
            $total = 0;
            foreach ($cartItems as $item) {
                $total += $item['price'] * $item['quantity'];
            }
            echo json_encode([
                'success' => true,
                'items' => $cartItems,
                'total' => $total,
                'count' => count($cartItems)
            ]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error getting cart']);
        }
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}
?>
