<?php
require_once '../config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

$user = getCurrentUser($db);
if (!$user || $user['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid user ID']);
    exit;
}

$userId = (int)$_GET['id'];
$userData = getUserById($db, $userId); // Assume this function exists in functions.php; if not, implement

if (!$userData) {
    http_response_code(404);
    echo json_encode(['error' => 'User not found']);
    exit;
}

// Remove sensitive data like password
unset($userData['password']);

echo json_encode($userData);
?>
