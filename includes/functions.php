<?php
// Utility functions

// Sanitize input
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Authenticate user
function authenticateUser($db, $identifier, $password) {
    $stmt = $db->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$identifier, $identifier]);
    $user = $stmt->fetch();
    
    if ($user && $password === $user['password']) {
        return $user;
    }
    
    return false;
}

// Get cart count for user
function getCartCount($db, $userId) {
    if (!$db) return 0;
    $stmt = $db->prepare("SELECT SUM(quantity) as total FROM cart WHERE user_id = ?");
    $stmt->execute([$userId]);
    $result = $stmt->fetch();
    return $result['total'] ?: 0;
}

// Get wishlist count for user
function getWishlistCount($db, $userId) {
    if (!$db) return 0;
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM wishlist WHERE user_id = ?");
    $stmt->execute([$userId]);
    $result = $stmt->fetch();
    return $result['total'] ?: 0;
}

// Get cart items for user
function getCartItems($db, $userId) {
    $stmt = $db->prepare("
        SELECT c.*, p.name, p.price, p.image_path, p.description
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.user_id = ?
        ORDER BY c.added_at DESC
    ");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

// Get wishlist items for user
function getWishlistItems($db, $userId) {
    $stmt = $db->prepare("
        SELECT w.*, p.name, p.price, p.image_path, p.description
        FROM wishlist w
        JOIN products p ON w.product_id = p.id
        WHERE w.user_id = ?
        ORDER BY w.added_at DESC
    ");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

// Get all products
function getProducts($db, $category = null, $search = null, $sort = 'name') {
    if (!$db) return [];
    $where = [];
    $params = [];

    if ($category) {
        $where[] = "category = ?";
        $params[] = $category;
    }

    if ($search) {
        $where[] = "(name LIKE ? OR description LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }

    $whereClause = $where ? "WHERE " . implode(" AND ", $where) : "";

    $orderBy = "ORDER BY ";
    switch ($sort) {
        case 'price_low':
            $orderBy .= "price ASC";
            break;
        case 'price_high':
            $orderBy .= "price DESC";
            break;
        case 'newest':
            $orderBy .= "created_at DESC";
            break;
        default:
            $orderBy .= "name ASC";
    }

    $stmt = $db->prepare("SELECT * FROM products $whereClause $orderBy");
    $stmt->execute($params);
    return $stmt->fetchAll();
}

// Get a single product by ID
function getProductById($db, $id) {
    $stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// Add to cart
function addToCart($db, $userId, $productId, $quantity = 1) {
    // Check if item already in cart
    $stmt = $db->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$userId, $productId]);
    $existing = $stmt->fetch();
    
    if ($existing) {
        // Update quantity
        $newQuantity = $existing['quantity'] + $quantity;
        $stmt = $db->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
        $stmt->execute([$newQuantity, $existing['id']]);
    } else {
        // Add new item
        $stmt = $db->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
        $stmt->execute([$userId, $productId, $quantity]);
    }
}

// Add to wishlist
function addToWishlist($db, $userId, $productId) {
    // Check if already in wishlist
    $stmt = $db->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$userId, $productId]);
    
    if (!$stmt->fetch()) {
        $stmt = $db->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)");
        $stmt->execute([$userId, $productId]);
    }
}

// Remove from cart
function removeFromCart($db, $userId, $productId) {
    $stmt = $db->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$userId, $productId]);
}

// Remove from wishlist
function removeFromWishlist($db, $userId, $productId) {
    $stmt = $db->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$userId, $productId]);
}

// Upload image
function uploadImage($file, $targetDir = 'uploads/') {
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }
    
    $fileName = uniqid() . '_' . basename($file['name']);
    $targetFile = $targetDir . $fileName;
    
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
    
    if (!in_array($imageFileType, $allowedTypes)) {
        return ['error' => 'Only JPG, JPEG, PNG & GIF files are allowed.'];
    }
    
    if ($file['size'] > 5000000) { // 5MB
        return ['error' => 'File is too large. Maximum size is 5MB.'];
    }
    
    if (move_uploaded_file($file['tmp_name'], $targetFile)) {
        return ['success' => $targetFile];
    } else {
        return ['error' => 'Failed to upload file.'];
    }
}

// Format price
function formatPrice($price) {
    return '₹' . number_format($price, 2);
}

function toggleRole($db, $user_id, $role) {
    if ($db === null) return false;
    try {
        $stmt = $db->prepare("UPDATE users SET role = ? WHERE id = ?");
        return $stmt->execute([$role, $user_id]);
    } catch (Exception $e) {
        return false;
    }
}

// Generate random discount for demo
function getRandomDiscount() {
    return rand(0, 30);
}

// Get category names for dropdown
function getCategories($db) {
    if (!$db) return [];
    $stmt = $db->prepare("SELECT name FROM categories ORDER BY name");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

// Get all categories for admin
function getAllCategories($db) {
    $stmt = $db->prepare("SELECT * FROM categories ORDER BY name");
    $stmt->execute();
    return $stmt->fetchAll();
}

// Add a new product
function addProduct($db, $data) {
    // Sanitize inputs
    $name = sanitize($data['name']);
    $price = floatval($data['price']);
    $description = sanitize($data['description']);
    $category = sanitize($data['category']);
    $sku = isset($data['sku']) ? sanitize($data['sku']) : '';
    $stock = isset($data['stock']) ? intval($data['stock']) : 0;
    $status = isset($data['status']) ? sanitize($data['status']) : 'active';
    $featured = isset($data['featured']) ? 1 : 0;
    $tags = isset($data['tags']) ? sanitize($data['tags']) : '';

    // Handle image upload
    $image_path = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $upload = uploadImage($_FILES['image']);
        if (isset($upload['success'])) {
            $image_path = $upload['success'];
        } else {
            return ['error' => $upload['error']];
        }
    }

    // Insert product
    $stmt = $db->prepare("INSERT INTO products (name, price, description, category, image_path, sku, stock, status, featured, tags) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$name, $price, $description, $category, $image_path, $sku, $stock, $status, $featured, $tags]);

    return ['success' => $db->lastInsertId()];
}

// Update an existing product
function updateProduct($db, $id, $data) {
    // Sanitize inputs
    $name = sanitize($data['name']);
    $price = floatval($data['price']);
    $description = sanitize($data['description']);
    $category = sanitize($data['category']);
    $sku = isset($data['sku']) ? sanitize($data['sku']) : '';
    $stock = isset($data['stock']) ? intval($data['stock']) : 0;
    $status = isset($data['status']) ? sanitize($data['status']) : 'active';
    $featured = isset($data['featured']) ? 1 : 0;
    $tags = isset($data['tags']) ? sanitize($data['tags']) : '';

    // Handle image upload if new image provided
    $image_path = isset($data['existing_image']) ? $data['existing_image'] : '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $upload = uploadImage($_FILES['image']);
        if (isset($upload['success'])) {
            $image_path = $upload['success'];
        } else {
            return ['error' => $upload['error']];
        }
    }

    // Update product
    $stmt = $db->prepare("UPDATE products SET name = ?, price = ?, description = ?, category = ?, image_path = ?, sku = ?, stock = ?, status = ?, featured = ?, tags = ? WHERE id = ?");
    $stmt->execute([$name, $price, $description, $category, $image_path, $sku, $stock, $status, $featured, $tags, $id]);

    return ['success' => true];
}

// Delete a product
function deleteProduct($db, $id) {
    $stmt = $db->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->rowCount() > 0;
}

// User CRUD functions
function getUsers($db, $role = null) {
    $where = [];
    $params = [];
    if ($role) {
        $where[] = "role = ?";
        $params[] = $role;
    }
    $whereClause = $where ? "WHERE " . implode(" AND ", $where) : "";
    $stmt = $db->prepare("SELECT id, username, email, first_name, last_name, role, phone, date_of_birth, bio, password, created_at FROM users $whereClause ORDER BY created_at DESC");
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function getUserById($db, $id) {
    $stmt = $db->prepare("SELECT id, username, email, first_name, last_name, role, phone, date_of_birth, bio, avatar, created_at FROM users WHERE id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch();
    return $user ?: false;
}

function addUser($db, $data) {
    $username = sanitize($data['username']);
    $email = sanitize($data['email']);
    $firstName = sanitize($data['firstName']);
    $lastName = sanitize($data['lastName']);
    $password = sanitize($data['password']);
    $role = sanitize($data['role'] ?? 'user');
    $phone = sanitize($data['phone'] ?? '');
    $dateOfBirth = $data['dateOfBirth'] ?? null;
    $bio = sanitize($data['bio'] ?? '');

    // Check if username or email exists
    $stmt = $db->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $email]);
    if ($stmt->fetch()) {
        return ['error' => 'Username or email already exists.'];
    }

    $stmt = $db->prepare("INSERT INTO users (username, email, first_name, last_name, password, role, phone, date_of_birth, bio) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$username, $email, $firstName, $lastName, $password, $role, $phone, $dateOfBirth, $bio]);
    return ['success' => $db->lastInsertId()];
}

function updateUser($db, $id, $data) {
    $username = sanitize($data['username']);
    $email = sanitize($data['email']);
    $firstName = sanitize($data['firstName']);
    $lastName = sanitize($data['lastName']);
    $role = sanitize($data['role'] ?? 'user');
    $phone = sanitize($data['phone'] ?? '');
    $dateOfBirth = $data['dateOfBirth'] ?? null;
    $bio = sanitize($data['bio'] ?? '');
    $password = $data['password'] ?? '';

    // Check if username or email exists for another user
    $stmt = $db->prepare("SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?");
    $stmt->execute([$username, $email, $id]);
    if ($stmt->fetch()) {
        return ['error' => 'Username or email already exists.'];
    }

    if (!empty($password)) {
        $plainPassword = sanitize($password);
        $stmt = $db->prepare("UPDATE users SET username = ?, email = ?, first_name = ?, last_name = ?, role = ?, phone = ?, date_of_birth = ?, bio = ?, password = ? WHERE id = ?");
        $stmt->execute([$username, $email, $firstName, $lastName, $role, $phone, $dateOfBirth, $bio, $plainPassword, $id]);
    } else {
        $stmt = $db->prepare("UPDATE users SET username = ?, email = ?, first_name = ?, last_name = ?, role = ?, phone = ?, date_of_birth = ?, bio = ? WHERE id = ?");
        $stmt->execute([$username, $email, $firstName, $lastName, $role, $phone, $dateOfBirth, $bio, $id]);
    }
    return ['success' => true];
}

function deleteUser($db, $id) {
    $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->rowCount() > 0;
}

// Category CRUD functions (assuming categories table: id, name, description, created_at)
function addCategory($db, $name, $description = '') {
    $name = sanitize($name);
    $description = sanitize($description);

    // Check if name exists
    $stmt = $db->prepare("SELECT id FROM categories WHERE name = ?");
    $stmt->execute([$name]);
    if ($stmt->fetch()) {
        return ['error' => 'Category name already exists.'];
    }

    $stmt = $db->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
    $stmt->execute([$name, $description]);
    return ['success' => $db->lastInsertId()];
}

function updateCategory($db, $id, $name, $description = '') {
    $name = sanitize($name);
    $description = sanitize($description);

    // Check if name exists for another category
    $stmt = $db->prepare("SELECT id FROM categories WHERE name = ? AND id != ?");
    $stmt->execute([$name, $id]);
    if ($stmt->fetch()) {
        return ['error' => 'Category name already exists.'];
    }

    $stmt = $db->prepare("UPDATE categories SET name = ?, description = ? WHERE id = ?");
    $stmt->execute([$name, $description, $id]);
    return ['success' => true];
}

function deleteCategory($db, $id) {
    $stmt = $db->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->rowCount() > 0;
}
?>
