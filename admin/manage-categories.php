<?php
$pageTitle = 'Manage Categories';
require_once '../config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

$user = getCurrentUser($db);
if (!$user || $user['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

// Handle form submissions
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_category'])) {
        $result = addCategory($db, $_POST['name'], $_POST['description'] ?? '');
        if (isset($result['error'])) {
            $message = $result['error'];
            $messageType = 'error';
        } else {
            $message = 'Category added successfully!';
            $messageType = 'success';
        }
    } elseif (isset($_POST['edit_category'])) {
        $result = updateCategory($db, $_POST['category_id'], $_POST['name'], $_POST['description'] ?? '');
        if (isset($result['error'])) {
            $message = $result['error'];
            $messageType = 'error';
        } else {
            $message = 'Category updated successfully!';
            $messageType = 'success';
        }
    } elseif (isset($_POST['delete_category'])) {
        if (deleteCategory($db, $_POST['category_id'])) {
            $message = 'Category deleted successfully!';
            $messageType = 'success';
        } else {
            $message = 'Error deleting category.';
            $messageType = 'error';
        }
    }
}

// Get all categories with product counts
$stmt = $db->prepare("
    SELECT c.*, COUNT(p.id) as product_count
    FROM categories c
    LEFT JOIN products p ON c.name = p.category
    GROUP BY c.id
    ORDER BY c.name
");
$stmt->execute();
$categories = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?> - Bookly</title>
    <link rel="icon" type="image/jpeg" href="../logo1.png" />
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
        <a href="index.php">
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
        <a href="manage-categories.php" class="active">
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
                <h1 class="h3 mb-0">Manage Categories</h1>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                    <i class="bi bi-plus-circle me-2"></i>Add Category
                </button>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($message); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Categories Table -->
            <div class="card shadow">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Products</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($categories)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">No categories found.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($categories as $category): ?>
                                        <tr>
                                            <td><?php echo $category['id']; ?></td>
                                            <td><?php echo htmlspecialchars($category['name']); ?></td>
                                            <td><?php echo htmlspecialchars($category['description'] ?? ''); ?></td>
                                            <td>
                                                <span class="badge bg-primary"><?php echo $category['product_count']; ?> products</span>
                                            </td>
                                            <td><?php echo date('M d, Y', strtotime($category['created_at'])); ?></td>
                                            <td>
                                                <button class="btn btn-warning btn-sm me-2" onclick="editCategory(<?php echo $category['id']; ?>)">
                                                    <i class="bi bi-pencil"></i> Edit
                                                </button>
                                                <button class="btn btn-danger btn-sm" onclick="deleteCategory(<?php echo $category['id']; ?>)">
                                                    <i class="bi bi-trash"></i> Delete
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Category Modal -->
    <div class="modal fade" id="addCategoryModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="name" class="form-label">Category Name *</label>
                                <input type="text" class="form-control" id="name" name="name" required maxlength="255">
                            </div>
                            <div class="col-12">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="3" maxlength="500"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="add_category" class="btn btn-primary">Add Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Category Modal -->
    <div class="modal fade" id="editCategoryModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <input type="hidden" id="editCategoryId" name="category_id">
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="editName" class="form-label">Category Name *</label>
                                <input type="text" class="form-control" id="editName" name="name" required maxlength="255">
                            </div>
                            <div class="col-12">
                                <label for="editDescription" class="form-label">Description</label>
                                <textarea class="form-control" id="editDescription" name="description" rows="3" maxlength="500"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="edit_category" class="btn btn-primary">Update Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/admin-main.js"></script>
    <script>
        function editCategory(categoryId) {
            // Fetch category data via AJAX or use PHP to populate
            // For simplicity, redirect to edit page or populate modal
            window.location.href = 'edit-category.php?id=' + categoryId;
        }

        function deleteCategory(categoryId) {
            if (confirm('Are you sure you want to delete this category? This will not delete associated products.')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = '<input type="hidden" name="category_id" value="' + categoryId + '"><input type="hidden" name="delete_category" value="1">';
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>
