<?php
require_once 'config.php';
require_once 'includes/functions.php';

echo "Testing database connection...\n";
try {
    $stmt = $db->query("SELECT COUNT(*) as count FROM products");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Products in database: " . $result['count'] . "\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "Testing getProducts function...\n";
$products = getProducts($db);
echo "Products fetched: " . count($products) . "\n";

echo "Testing getCategories function...\n";
$categories = getCategories($db);
echo "Categories: " . implode(', ', $categories) . "\n";

echo "Testing user login...\n";
$user = authenticateUser($db, 'admin', 'admin123');
if ($user) {
    echo "Admin login successful: " . $user['username'] . "\n";
} else {
    echo "Admin login failed\n";
}

echo "All tests completed.\n";
?>
