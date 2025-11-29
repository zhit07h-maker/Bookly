<?php
require_once 'config.php';

echo "Database connection test:\n";

try {
    $stmt = $db->query("SELECT 1");
    echo "Connection successful!\n";
    
    // Test if tables exist
    $tables = ['users', 'products', 'cart', 'wishlist', 'categories', 'orders'];
    foreach ($tables as $table) {
        $stmt = $db->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            echo "Table '$table' exists.\n";
        } else {
            echo "Table '$table' does not exist.\n";
        }
    }
    
    // Test users table has data
    $stmt = $db->query("SELECT COUNT(*) FROM users");
    $count = $stmt->fetchColumn();
    echo "Number of users: $count\n";
    
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage() . "\n";
}
?>
