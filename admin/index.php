<?php
$pageTitle = 'Admin Dashboard';
require_once '../config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

$user = getCurrentUser($db);
if (!$user || $user['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

// Get statistics
$stmt = $db->prepare("SELECT COUNT(*) as total FROM users WHERE role != 'admin'");
$stmt->execute();
$usersCount = $stmt->fetch()['total'];

$stmt = $db->prepare("SELECT COUNT(*) as total FROM products");
$stmt->execute();
$productsCount = $stmt->fetch()['total'];

$stmt = $db->prepare("SELECT COUNT(*) as total FROM categories");
$stmt->execute();
$categoriesCount = $stmt->fetch()['total'];

$ordersCount = 0; // Placeholder
$revenue = 0; // Placeholder
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?> - Bookly</title>
    <link rel="icon" type="image/png" href="../logo1.png" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/admin-styles.css">
</head>
<body>
    <!-- Header Profile Avatar & Dropdown -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="../index.php">Bookly</a>
            <div class="d-flex align-items-center ms-auto">
                <!-- Dark Mode Toggle Button -->
                <button id="darkModeToggle" class="btn btn-outline-dark btn-sm me-3" title="Toggle dark mode">
                    <i class="bi bi-moon"></i>
                </button>
                <?php if ($user): ?>
                <div id="profileDropdown" class="dropdown">
                    <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" id="profileMenuLink" data-bs-toggle="dropdown" aria-expanded="false">
                        <img id="profileAvatar" src="<?php echo htmlspecialchars($user['avatar'] ?? '../logo1.png'); ?>" alt="Profile" class="rounded-circle me-2" width="55" height="55">
                        <span id="profileName" class="fw-semibold"><?php echo htmlspecialchars($user['first_name'] ?? $user['username']); ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileMenuLink">
                        <li><a class="dropdown-item" href="../profile.php">View Profile</a></li>
                        <li><a class="dropdown-item" href="../profile.php?edit=true">Edit Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="#" id="logoutBtn">Logout</a></li>
                    </ul>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <div class="sidebar">
        <h2 style="display: flex; align-items: center;"><img src="../logo2.png" alt="Logo" style="height:100px;width:70px;margin-right:1px;"><span><i class="bi bi-shield-check"></i> Admin Panel</span></h2>
        <a href="index.php" class="active">
            <i class="bi bi-house"></i> Dashboard
        </a>
        <a href="manage-users.php">
            <i class="bi bi-people"></i> Manage Users
        </a>
        <a href="manage-admins.php">
            <i class="bi bi-person-badge"></i> Manage Admins
        </a>
        <a href="manage-products.php">
            <i class="bi bi-box-seam"></i> Manage Products
        </a>
        <a href="manage-categories.php">
            <i class="bi bi-tags"></i> Manage Categories
        </a>
        <a href="add-product.php">
            <i class="bi bi-plus-circle"></i> Add Product
        </a>
        <hr style="border-color: #495057; margin: 20px 15px;">
        <a href="../profile.php">
            <i class="bi bi-person"></i> Profile
        </a>
        <a href="../logout.php">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>

    <!-- Content -->
    <div class="content">
        <div class="container-fluid py-4">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Dashboard</h1>
                <div class="text-muted">Welcome back, <?php echo htmlspecialchars($user['first_name'] ?? $user['username']); ?>!</div>
            </div>

            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-md-3 mb-4">
                    <div class="card shadow h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-people-fill text-primary" style="font-size: 3rem;"></i>
                            <h3 class="mt-3"><?php echo $usersCount; ?></h3>
                            <p class="text-muted mb-0">Total Users</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card shadow h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-box-seam-fill text-success" style="font-size: 3rem;"></i>
                            <h3 class="mt-3"><?php echo $productsCount; ?></h3>
                            <p class="text-muted mb-0">Total Products</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card shadow h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-tags-fill text-warning" style="font-size: 3rem;"></i>
                            <h3 class="mt-3"><?php echo $categoriesCount; ?></h3>
                            <p class="text-muted mb-0">Total Categories</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card shadow h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-receipt-fill text-info" style="font-size: 3rem;"></i>
                            <h3 class="mt-3"><?php echo $ordersCount; ?></h3>
                            <p class="text-muted mb-0">Total Orders</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="row mb-4">
                <div class="col-12">
                    <h4 class="mb-3">Quick Actions</h4>
                </div>
                <div class="col-md-3 mb-3">
                    <a href="add-product.php" class="btn btn-primary w-100 p-3">
                        <i class="bi bi-plus-circle me-2"></i>Add Product
                    </a>
                </div>
                <div class="col-md-3 mb-3">
                    <a href="manage-products.php" class="btn btn-success w-100 p-3">
                        <i class="bi bi-box-seam me-2"></i>Manage Products
                    </a>
                </div>
                <div class="col-md-3 mb-3">
                    <a href="manage-users.php" class="btn btn-warning w-100 p-3">
                        <i class="bi bi-people me-2"></i>Manage Users
                    </a>
                </div>
                <div class="col-md-3 mb-3">
                    <a href="manage-categories.php" class="btn btn-info w-100 p-3">
                        <i class="bi bi-tags me-2"></i>Manage Categories
                    </a>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card shadow">
                        <div class="card-header">
                            <h5 class="mb-0">Recent Products</h5>
                        </div>
                        <div class="card-body">
                            <?php
                            $stmt = $db->prepare("SELECT name, created_at FROM products ORDER BY created_at DESC LIMIT 5");
                            $stmt->execute();
                            $recentProducts = $stmt->fetchAll();
                            if (empty($recentProducts)): ?>
                                <p class="text-muted">No products added yet.</p>
                            <?php else: ?>
                                <ul class="list-group list-group-flush">
                                    <?php foreach ($recentProducts as $product): ?>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <?php echo htmlspecialchars($product['name']); ?>
                                            <small class="text-muted"><?php echo date('M d, Y', strtotime($product['created_at'])); ?></small>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card shadow">
                        <div class="card-header">
                            <h5 class="mb-0">Recent Users</h5>
                        </div>
                        <div class="card-body">
                            <?php
                            $stmt = $db->prepare("SELECT username, created_at FROM users WHERE role != 'admin' ORDER BY created_at DESC LIMIT 5");
                            $stmt->execute();
                            $recentUsers = $stmt->fetchAll();
                            if (empty($recentUsers)): ?>
                                <p class="text-muted">No users registered yet.</p>
                            <?php else: ?>
                                <ul class="list-group list-group-flush">
                                    <?php foreach ($recentUsers as $user): ?>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <?php echo htmlspecialchars($user['username']); ?>
                                            <small class="text-muted"><?php echo date('M d, Y', strtotime($user['created_at'])); ?></small>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/admin-main.js"></script>
</body>
</html>
