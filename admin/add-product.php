<?php
$pageTitle = 'Add Product - Admin';
require_once '../config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

$user = getCurrentUser($db);
if (!$user || $user['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

// Handle form submission
$successMessage = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate required fields
    $requiredFields = ['name', 'price', 'description'];
    $errors = [];
    
    foreach ($requiredFields as $field) {
        if (empty($_POST[$field])) {
            $errors[] = ucfirst($field) . ' is required.';
        }
    }
    
    if (empty($errors)) {
        // Prepare data for addProduct
        $data = [
            'name' => $_POST['name'],
            'price' => $_POST['price'],
            'description' => $_POST['description'],
            'category' => $_POST['category'] ?? '',
            'sku' => $_POST['sku'] ?? '',
            'stock' => $_POST['stock'] ?? 0,
            'status' => $_POST['status'] ?? 'active',
            'featured' => isset($_POST['featured']) ? 1 : 0,
            'tags' => $_POST['tags'] ?? ''
        ];
        
        // Call addProduct (it handles image upload internally)
        $result = addProduct($db, $data);
        
        if (isset($result['success'])) {
            $successMessage = 'Product added successfully!';
            // Clear form data
            $_POST = [];
        } else {
            $errorMessage = $result['error'] ?? 'Failed to add product.';
        }
    } else {
        $errorMessage = implode(' ', $errors);
    }
}

// Get categories for dropdown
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
        <a href="manage-products.php">
            <i class="bi bi-box-seam"></i> Manage Products
        </a>
        <a href="manage-categories.php">
            <i class="bi bi-tags"></i> Manage Categories
        </a>
        <a href="add-product.php" class="active">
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
                <h1 class="h3 mb-0">Add New Product</h1>
                <a href="index.php" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Back to Dashboard
                </a>
            </div>

            <div class="card shadow">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-plus-circle me-2"></i>Add New Product</h5>
                </div>
                <div class="card-body">
                    <?php if ($successMessage): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php echo htmlspecialchars($successMessage); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($errorMessage): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo htmlspecialchars($errorMessage); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <form id="productForm" method="POST" enctype="multipart/form-data">
                        <div class="row g-3">
                            <!-- Product Name Field -->
                            <div class="col-md-6">
                                <label for="name" class="form-label">
                                    <i class="bi bi-tag"></i> Product Name <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-box"></i></span>
                                    <input 
                                        type="text" 
                                        id="name" 
                                        name="name"
                                        class="form-control" 
                                        placeholder="Enter product name" 
                                        value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                                        required
                                        maxlength="100"
                                    >
                                </div>
                                <div class="form-text">Maximum 100 characters</div>
                            </div>
                            
                            <!-- Product Price Field -->
                            <div class="col-md-6">
                                <label for="price" class="form-label">
                                    <i class="bi bi-currency-rupee"></i> Price <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">₹</span>
                                    <input 
                                        type="number" 
                                        id="price"
                                        name="price"
                                        class="form-control" 
                                        placeholder="0.00" 
                                        step="0.01" 
                                        min="0" 
                                        max="999999.99"
                                        value="<?php echo htmlspecialchars($_POST['price'] ?? ''); ?>"
                                        required
                                    >
                                </div>
                                <div class="form-text">Enter price in Indian Rupees</div>
                            </div>
                            
                            <!-- Product Category Field -->
                            <div class="col-md-6">
                                <label for="category" class="form-label">
                                    <i class="bi bi-collection"></i> Category
                                </label>
                                <select id="category" name="category" class="form-select">
                                    <option value="">Select Category</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?php echo htmlspecialchars($category); ?>" <?php echo (($_POST['category'] ?? '') === $category) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($category); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <!-- Product SKU Field -->
                            <div class="col-md-6">
                                <label for="sku" class="form-label">
                                    <i class="bi bi-upc"></i> SKU
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-hash"></i></span>
                                    <input 
                                        type="text" 
                                        id="sku"
                                        name="sku"
                                        class="form-control" 
                                        placeholder="Product SKU"
                                        value="<?php echo htmlspecialchars($_POST['sku'] ?? ''); ?>"
                                        maxlength="50"
                                        pattern="[A-Za-z0-9-_]+"
                                    >
                                </div>
                                <div class="form-text">Unique product identifier</div>
                            </div>
                            
                            <!-- Product Image Upload -->
                            <div class="col-md-6">
                                <label for="image" class="form-label">
                                    <i class="bi bi-image"></i> Product Image
                                </label>
                                <div class="input-group">
                                    <input 
                                        type="file" 
                                        id="image"
                                        name="image"
                                        class="form-control" 
                                        accept="image/*"
                                    >
                                </div>
                                <div class="form-text">Upload JPG, PNG, or GIF (Max 5MB)</div>
                            </div>
                            
                            <!-- Product Description Field -->
                            <div class="col-12">
                                <label for="description" class="form-label">
                                    <i class="bi bi-card-text"></i> Description <span class="text-danger">*</span>
                                </label>
                                <textarea 
                                    id="description"
                                    name="description"
                                    class="form-control" 
                                    rows="3" 
                                    placeholder="Enter product description"
                                    required
                                    maxlength="500"
                                ><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                                <div class="form-text">Maximum 500 characters</div>
                            </div>
                            
                            <!-- Stock Quantity Field -->
                            <div class="col-md-4">
                                <label for="stock" class="form-label">
                                    <i class="bi bi-boxes"></i> Stock Quantity
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-123"></i></span>
                                    <input 
                                        type="number" 
                                        id="stock"
                                        name="stock"
                                        class="form-control" 
                                        placeholder="0" 
                                        min="0" 
                                        max="99999"
                                        value="<?php echo htmlspecialchars($_POST['stock'] ?? '0'); ?>"
                                    >
                                </div>
                            </div>
                            
                            <!-- Product Status Field -->
                            <div class="col-md-4">
                                <label for="status" class="form-label">
                                    <i class="bi bi-toggle-on"></i> Status
                                </label>
                                <select id="status" name="status" class="form-select">
                                    <option value="active" <?php echo (($_POST['status'] ?? 'active') === 'active') ? 'selected' : ''; ?>>Active</option>
                                    <option value="inactive" <?php echo (($_POST['status'] ?? '') === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                                    <option value="discontinued" <?php echo (($_POST['status'] ?? '') === 'discontinued') ? 'selected' : ''; ?>>Discontinued</option>
                                    <option value="out-of-stock" <?php echo (($_POST['status'] ?? '') === 'out-of-stock') ? 'selected' : ''; ?>>Out of Stock</option>
                                </select>
                            </div>
                            
                            <!-- Featured Product Field -->
                            <div class="col-md-4">
                                <label for="featured" class="form-label">
                                    <i class="bi bi-star"></i> Featured
                                </label>
                                <div class="form-check form-switch mt-2">
                                    <input 
                                        class="form-check-input" 
                                        type="checkbox" 
                                        id="featured"
                                        name="featured"
                                        <?php echo (isset($_POST['featured'])) ? 'checked' : ''; ?>
                                    >
                                    <label class="form-check-label" for="featured">
                                        Mark as featured product
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Product Tags Field -->
                            <div class="col-12">
                                <label for="tags" class="form-label">
                                    <i class="bi bi-tags"></i> Tags
                                </label>
                                <input 
                                    type="text" 
                                    id="tags"
                                    name="tags"
                                    class="form-control" 
                                    placeholder="Enter tags separated by commas (e.g., fiction, bestseller, new)"
                                    value="<?php echo htmlspecialchars($_POST['tags'] ?? ''); ?>"
                                >
                                <div class="form-text">Separate multiple tags with commas</div>
                            </div>
                        </div>
                        
                        <!-- Form Actions -->
                        <div class="form-actions mt-4">
                            <div class="row">
                                <div class="col-md-6">
                                    <button type="submit" class="btn btn-success w-100">
                                        <i class="bi bi-plus-circle"></i> Add Product
                                    </button>
                                </div>
                                <div class="col-md-3">
                                    <button type="button" class="btn btn-secondary w-100" onclick="resetProductForm()">
                                        <i class="bi bi-arrow-clockwise"></i> Reset
                                    </button>
                                </div>
                                <div class="col-md-3">
                                    <button type="button" class="btn btn-outline-primary w-100" onclick="window.location.href='index.php'">
                                        <i class="bi bi-arrow-left"></i> Back to Dashboard
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/admin-main.js"></script>
    <script>
// Reset product form
function resetProductForm() {
    const form = document.getElementById('productForm');
    if (form) {
        form.reset();
        // Reset stock to 0
        document.getElementById('stock').value = '0';
        // Reset featured checkbox
        document.getElementById('featured').checked = false;
    }
}

// Auto-generate SKU based on product name
document.getElementById('name').addEventListener('input', function() {
    const name = this.value;
    const skuField = document.getElementById('sku');
    
    if (name && !skuField.value) {
        // Generate SKU from product name
        const sku = name
            .toLowerCase()
            .replace(/[^a-z0-9]/g, '-')
            .replace(/-+/g, '-')
            .replace(/^-|-$/g, '')
            .substring(0, 20);
        
        skuField.value = sku.toUpperCase();
    }
});

// Character counter for description
document.getElementById('description').addEventListener('input', function() {
    const maxLength = 500;
    const currentLength = this.value.length;
    const formText = this.parentNode.querySelector('.form-text');
    
    if (formText) {
        formText.textContent = `Maximum 500 characters (${currentLength}/500)`;
        
        if (currentLength > maxLength * 0.9) {
            formText.classList.add('text-warning');
        } else {
            formText.classList.remove('text-warning');
        }
    }
});
</script>
</body>
</html>
