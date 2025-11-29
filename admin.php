<?php
$pageTitle = 'Admin Dashboard';
require_once 'config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

$user = getCurrentUser($db);
if (!$user || $user['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

// Get statistics
$stmt = $db->prepare("SELECT COUNT(*) as total FROM users WHERE role != 'admin'");
$stmt->execute();
$usersCount = $stmt->fetch()['total'];

$stmt = $db->prepare("SELECT COUNT(*) as total FROM products");
$stmt->execute();
$productsCount = $stmt->fetch()['total'];

$stmt = $db->prepare("SELECT COUNT(*) as total FROM orders");
$stmt->execute();
$ordersCount = $stmt->fetch()['total'];

$revenue = 0; // Placeholder, implement if needed
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?> - Bookly</title>
    <link rel="icon" type="image/jpeg" href="logo1.png" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h1 class="display-4 fw-bold text-center mb-4">Admin Dashboard</h1>
            <p class="text-muted text-center mb-5">Welcome back, <?php echo htmlspecialchars($user['first_name'] ?? $user['username']); ?>!</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-5">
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
                    <i class="bi bi-receipt-fill text-warning" style="font-size: 3rem;"></i>
                    <h3 class="mt-3"><?php echo $ordersCount; ?></h3>
                    <p class="text-muted mb-0">Total Orders</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card shadow h-100">
                <div class="card-body text-center">
                    <i class="bi bi-currency-rupee text-info" style="font-size: 3rem;"></i>
                    <h3 class="mt-3">₹<?php echo number_format($revenue, 2); ?></h3>
                    <p class="text-muted mb-0">Total Revenue</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-5">
        <div class="col-12">
            <h3 class="mb-4">Quick Actions</h3>
        </div>
        <div class="col-md-3 mb-3">
            <a href="admin/add-product.php" class="btn btn-primary w-100 p-3">
                <i class="bi bi-plus-circle me-2"></i>Add Product
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="admin/manage-products.php" class="btn btn-success w-100 p-3">
                <i class="bi bi-box-seam me-2"></i>Manage Products
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="admin/manage-users.php" class="btn btn-warning w-100 p-3">
                <i class="bi bi-people me-2"></i>Manage Users
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="admin/manage-orders.php" class="btn btn-info w-100 p-3">
                <i class="bi bi-receipt me-2"></i>Manage Orders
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

<!-- <?php include 'includes/footer.php'; ?> -->
</body>
</html>
