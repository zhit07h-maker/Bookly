<?php
$pageTitle = 'Manage Products';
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
    if (isset($_POST['edit_product'])) {
        $result = updateProduct($db, $_POST['product_id'], $_POST);
        if (isset($result['error'])) {
            $message = $result['error'];
            $messageType = 'error';
        } else {
            $message = 'Product updated successfully!';
            $messageType = 'success';
        }
    } elseif (isset($_POST['delete_product'])) {
        if (deleteProduct($db, $_POST['product_id'])) {
            $message = 'Product deleted successfully!';
            $messageType = 'success';
        } else {
            $message = 'Error deleting product.';
            $messageType = 'error';
        }
    }
}

// Get all products
$products = getProducts($db);
$categories = getCategories($db);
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
        <a href="manage-products.php" class="active">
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
                <h1 class="h3 mb-0">Manage Products</h1>
                <a href="add-product.php" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Add Product
                </a>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($message); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Products Table -->
            <div class="card shadow">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                    <th>Status</th>
                                    <th>Featured</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($products)): ?>
                                    <tr>
                                        <td colspan="9" class="text-center text-muted">No products found.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($products as $product): ?>
                                        <tr>
                                            <td><?php echo $product['id']; ?></td>
                                            <td>
                                                <?php if ($product['image_path']): ?>
                                                    <img src="../<?php echo htmlspecialchars($product['image_path']); ?>" alt="Product" style="width: 50px; height: 50px; object-fit: cover;">
                                                <?php else: ?>
                                                    <div class="bg-light d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                        <i class="bi bi-image text-muted"></i>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                                            <td><?php echo htmlspecialchars($product['category'] ?? ''); ?></td>
                                            <td><?php echo formatPrice($product['price']); ?></td>
                                            <td><?php echo $product['stock']; ?></td>
                                            <td>
                                                <span class="badge bg-<?php echo $product['status'] === 'active' ? 'success' : 'secondary'; ?>">
                                                    <?php echo htmlspecialchars($product['status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($product['featured']): ?>
                                                    <i class="bi bi-star-fill text-warning"></i>
                                                <?php else: ?>
                                                    <i class="bi bi-star text-muted"></i>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <button class="btn btn-warning btn-sm me-2" onclick="editProduct(<?php echo $product['id']; ?>)">
                                                    <i class="bi bi-pencil"></i> Edit
                                                </button>
                                                <button class="btn btn-danger btn-sm" onclick="deleteProduct(<?php echo $product['id']; ?>)">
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

    <!-- Edit Product Modal -->
    <div class="modal fade" id="editProductModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" id="editProductId" name="product_id">
                    <input type="hidden" id="editExistingImage" name="existing_image">
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="editName" class="form-label">Product Name *</label>
                                <input type="text" class="form-control" id="editName" name="name" required>
                            </div>
                            <div class="col-md-6">
                                <label for="editPrice" class="form-label">Price *</label>
                                <div class="input-group">
                                    <span class="input-group-text">₹</span>
                                    <input type="number" class="form-control" id="editPrice" name="price" step="0.01" min="0" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="editCategory" class="form-label">Category</label>
                                <select id="editCategory" name="category" class="form-select">
                                    <option value="">Select Category</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?php echo htmlspecialchars($category); ?>"><?php echo htmlspecialchars($category); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="editSku" class="form-label">SKU</label>
                                <input type="text" class="form-control" id="editSku" name="sku">
                            </div>
                            <div class="col-md-6">
                                <label for="editStock" class="form-label">Stock</label>
                                <input type="number" class="form-control" id="editStock" name="stock" min="0">
                            </div>
                            <div class="col-md-6">
                                <label for="editStatus" class="form-label">Status</label>
                                <select id="editStatus" name="status" class="form-select">
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                    <option value="discontinued">Discontinued</option>
                                    <option value="out-of-stock">Out of Stock</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="editImage" class="form-label">New Image (optional)</label>
                                <input type="file" class="form-control" id="editImage" name="image" accept="image/*">
                                <div class="form-text">Leave empty to keep current image</div>
                            </div>
                            <div class="col-md-6">
                                <label for="editFeatured" class="form-label">Featured</label>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" id="editFeatured" name="featured">
                                    <label class="form-check-label" for="editFeatured">Mark as featured</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="editDescription" class="form-label">Description *</label>
                                <textarea class="form-control" id="editDescription" name="description" rows="3" required></textarea>
                            </div>
                            <div class="col-12">
                                <label for="editTags" class="form-label">Tags</label>
                                <input type="text" class="form-control" id="editTags" name="tags" placeholder="Enter tags separated by commas">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="edit_product" class="btn btn-primary">Update Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function editProduct(productId) {
            fetch('../ajax/get-product.php?id=' + productId)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const product = data.product;
                        // Populate the modal fields
                        document.getElementById('editProductId').value = product.id;
                        document.getElementById('editExistingImage').value = product.image_path;
                        document.getElementById('editName').value = product.name;
                        document.getElementById('editPrice').value = product.price;
                        document.getElementById('editCategory').value = product.category;
                        document.getElementById('editSku').value = product.sku;
                        document.getElementById('editStock').value = product.stock;
                        document.getElementById('editStatus').value = product.status;
                        document.getElementById('editFeatured').checked = product.featured == 1;
                        document.getElementById('editDescription').value = product.description;
                        document.getElementById('editTags').value = product.tags;
                        // Show the modal
                        const modal = new bootstrap.Modal(document.getElementById('editProductModal'));
                        modal.show();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error fetching product data');
                });
        }

        function deleteProduct(productId) {
            if (confirm('Are you sure you want to delete this product?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = '<input type="hidden" name="product_id" value="' + productId + '"><input type="hidden" name="delete_product" value="1">';
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>
