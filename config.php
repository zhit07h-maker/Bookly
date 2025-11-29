<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'bookly');

// Initialize $db
$db = null;

// Create connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create database if it doesn't exist
    $pdo->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME);
    $pdo->exec("USE " . DB_NAME);

    // Set $db to $pdo
    $db = $pdo;

    // Create tables
    $tables = [
        "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            role ENUM('user', 'admin') DEFAULT 'user',
            first_name VARCHAR(50),
            last_name VARCHAR(50),
            email VARCHAR(100),
            avatar VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",

        "CREATE TABLE IF NOT EXISTS products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            price DECIMAL(10,2) NOT NULL,
            description TEXT,
            category VARCHAR(100),
            image_path VARCHAR(255),
            sku VARCHAR(50),
            stock INT DEFAULT 0,
            status ENUM('active', 'inactive', 'discontinued', 'out-of-stock') DEFAULT 'active',
            featured TINYINT(1) DEFAULT 0,
            tags VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",

        "CREATE TABLE IF NOT EXISTS cart (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            product_id INT NOT NULL,
            quantity INT DEFAULT 1,
            added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
            UNIQUE KEY unique_cart_item (user_id, product_id)
        )",

        "CREATE TABLE IF NOT EXISTS wishlist (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            product_id INT NOT NULL,
            added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
            UNIQUE KEY unique_wishlist_item (user_id, product_id)
        )",

        "CREATE TABLE IF NOT EXISTS categories (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) UNIQUE NOT NULL,
            description TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",

        "CREATE TABLE IF NOT EXISTS orders (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            total_amount DECIMAL(10,2) NOT NULL,
            status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )"
    ];

    foreach ($tables as $table) {
        $pdo->exec($table);
    }

    // Alter existing users table if columns are named firstName, lastName
    try {
        $stmt = $pdo->prepare("SHOW COLUMNS FROM users LIKE 'firstName'");
        $stmt->execute();
        if ($stmt->fetch()) {
            $pdo->exec("ALTER TABLE users CHANGE firstName first_name VARCHAR(50)");
            $pdo->exec("ALTER TABLE users CHANGE lastName last_name VARCHAR(50)");
        }
    } catch (Exception $e) {
        // Ignore if columns don't exist or already renamed
    }

    // Add missing columns to users table if they don't exist
    try {
        $stmt = $pdo->prepare("SHOW COLUMNS FROM users LIKE 'phone'");
        $stmt->execute();
        if (!$stmt->fetch()) {
            $pdo->exec("ALTER TABLE users ADD COLUMN phone VARCHAR(20)");
        }
    } catch (Exception $e) {
        // Ignore if column already exists or error
    }

    try {
        $stmt = $pdo->prepare("SHOW COLUMNS FROM users LIKE 'date_of_birth'");
        $stmt->execute();
        if (!$stmt->fetch()) {
            $pdo->exec("ALTER TABLE users ADD COLUMN date_of_birth DATE");
        }
    } catch (Exception $e) {
        // Ignore if column already exists or error
    }

    try {
        $stmt = $pdo->prepare("SHOW COLUMNS FROM users LIKE 'bio'");
        $stmt->execute();
        if (!$stmt->fetch()) {
            $pdo->exec("ALTER TABLE users ADD COLUMN bio TEXT");
        }
    } catch (Exception $e) {
        // Ignore if column already exists or error
    }

    // Insert default admin user if not exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE role = 'admin'");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $adminPassword = 'admin123';
        $pdo->exec("INSERT INTO users (username, password, role, first_name, last_name) VALUES ('admin', '$adminPassword', 'admin', 'System', 'Administrator')");
    }

    // Insert demo admin user 'hit' if not exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = 'hit'");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $hitPassword = '123';
        $pdo->exec("INSERT INTO users (username, password, role, first_name, last_name) VALUES ('hit', '$hitPassword', 'admin', 'Demo', 'Admin')");
    }

    // Insert demo products if none exist
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM products");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $demoProducts = [
            [
                'name' => 'House of Sky Breath',
                'price' => 870.00,
                'description' => 'A captivating fantasy novel by Lauren Asher.',
                'category' => 'Books',
                'image_path' => 'images/product-item1.png'
            ],
            [
                'name' => 'Heartland Stars',
                'price' => 870.00,
                'description' => 'Romantic tale set in the heartland.',
                'category' => 'Books',
                'image_path' => 'images/product-item2.png'
            ],
            [
                'name' => 'Heavenly Bodies',
                'price' => 870.00,
                'description' => 'Mystery thriller with celestial themes.',
                'category' => 'Books',
                'image_path' => 'images/product-item3.png'
            ],
            [
                'name' => 'His Saving Grace',
                'price' => 870.00,
                'description' => 'Inspirational story of redemption.',
                'category' => 'Books',
                'image_path' => 'images/product-item4.png'
            ],
            [
                'name' => 'My Dearest Darkest',
                'price' => 870.00,
                'description' => 'Dark romance novel.',
                'category' => 'Books',
                'image_path' => 'images/product-item5.png'
            ],
            [
                'name' => 'The Story of Success',
                'price' => 870.00,
                'description' => 'Motivational book on achieving success.',
                'category' => 'Books',
                'image_path' => 'images/product-item6.png'
            ],
            [
                'name' => 'Digital Dreams',
                'price' => 450.00,
                'description' => 'E-book collection of futuristic stories.',
                'category' => 'E-Books',
                'image_path' => 'images/product-item1.png'
            ],
            [
                'name' => 'Audio Adventures',
                'price' => 1200.00,
                'description' => 'Audiobook series for immersive listening.',
                'category' => 'Audio Books',
                'image_path' => 'images/product-item2.png'
            ],
            [
                'name' => 'Book Accessories Pack',
                'price' => 250.00,
                'description' => 'Essential accessories for book lovers.',
                'category' => 'Accessories',
                'image_path' => 'images/product-item3.png'
            ]
        ];

        $stmt = $pdo->prepare("INSERT INTO products (name, price, description, category, image_path) VALUES (?, ?, ?, ?, ?)");
        foreach ($demoProducts as $product) {
            $stmt->execute([
                $product['name'],
                $product['price'],
                $product['description'],
                $product['category'],
                $product['image_path']
            ]);
        }
    }

    // Insert demo categories if none exist
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM categories");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $demoCategories = [
            ['name' => 'Books', 'description' => 'Physical books and novels'],
            ['name' => 'E-Books', 'description' => 'Digital books and e-readers'],
            ['name' => 'Audio Books', 'description' => 'Audiobooks and spoken word'],
            ['name' => 'Accessories', 'description' => 'Book-related accessories']
        ];

        $stmt = $pdo->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
        foreach ($demoCategories as $category) {
            $stmt->execute([$category['name'], $category['description']]);
        }
    }

} catch(PDOException $e) {
    // If connection fails, set $db to null
    $db = null;
}

// Ensure $db has the correct attributes if set
if ($db !== null) {
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
}
?>
