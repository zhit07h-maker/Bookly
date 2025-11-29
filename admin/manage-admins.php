<?php
$pageTitle = 'Manage Admins';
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
    if (isset($_POST['add_admin'])) {
        $result = addUser($db, $_POST);
        if (isset($result['error'])) {
            $message = $result['error'];
            $messageType = 'error';
        } else {
            $message = 'Admin added successfully!';
            $messageType = 'success';
        }
    } elseif (isset($_POST['edit_admin'])) {
        $result = updateUser($db, $_POST['user_id'], $_POST);
        if (isset($result['error'])) {
            $message = $result['error'];
            $messageType = 'error';
        } else {
            $message = 'Admin updated successfully!';
            $messageType = 'success';
        }
    } elseif (isset($_POST['delete_admin'])) {
        if (deleteUser($db, $_POST['user_id'])) {
            $message = 'Admin deleted successfully!';
            $messageType = 'success';
        } else {
            $message = 'Error deleting admin.';
            $messageType = 'error';
        }
    }
}

// Get all admin users
$admins = getUsers($db, 'admin');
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
        <h2><img src="../logo2.png" alt="Logo"><span><i class="bi bi-shield-check"></i> Admin Panel</span></h2>
        <a href="index.php">
            <i class="bi bi-house"></i> Dashboard
        </a>
        <a href="manage-users.php">
            <i class="bi bi-people"></i> Manage Users
        </a>
        <a href="manage-admins.php" class="active">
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
                <h1 class="h3 mb-0">Manage Admins</h1>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAdminModal">
                    <i class="bi bi-plus-circle me-2"></i>Add Admin
                </button>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($message); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Admins Table -->
            <div class="card shadow">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Username</th>
                                    <th>Password</th>
                                    <th>Role</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($admins)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">No admins found.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($admins as $a): ?>
                                        <tr>
                                            <td><?php echo $a['id']; ?></td>
                                            <td><?php echo htmlspecialchars($a['username']); ?></td>
                                            <td><?php echo htmlspecialchars($a['password']); ?></td>
                                            <td><?php echo htmlspecialchars($a['role']); ?></td>
                                            <td>
                                                <button class="btn btn-warning btn-sm me-2" onclick="editAdmin(<?php echo $a['id']; ?>)">
                                                    <i class="bi bi-pencil"></i> Edit
                                                </button>
                                                <button class="btn btn-danger btn-sm" onclick="deleteAdmin(<?php echo $a['id']; ?>)">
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

    <!-- Add Admin Modal -->
    <div class="modal fade" id="addAdminModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Admin</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" name="username" required>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="col-md-6">
                                <label for="firstName" class="form-label">First Name</label>
                                <input type="text" class="form-control" id="firstName" name="firstName" required>
                            </div>
                            <div class="col-md-6">
                                <label for="lastName" class="form-label">Last Name</label>
                                <input type="text" class="form-control" id="lastName" name="lastName" required>
                            </div>
                            <div class="col-12">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Phone</label>
                                <input type="tel" class="form-control" id="phone" name="phone">
                            </div>
                            <div class="col-md-6">
                                <label for="dateOfBirth" class="form-label">Date of Birth</label>
                                <input type="date" class="form-control" id="dateOfBirth" name="dateOfBirth">
                            </div>
                            <div class="col-12">
                                <label for="bio" class="form-label">Bio</label>
                                <textarea class="form-control" id="bio" name="bio" rows="3" placeholder="Tell us about yourself..."></textarea>
                            </div>
                        </div>
                        <input type="hidden" name="role" value="admin">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="add_admin" class="btn btn-primary">Add Admin</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Admin Modal -->
    <div class="modal fade" id="editAdminModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Admin</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" id="editAdminId" name="user_id">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="editUsername" class="form-label">Username</label>
                                <input type="text" class="form-control" id="editUsername" name="username" required>
                            </div>
                            <div class="col-md-6">
                                <label for="editEmail" class="form-label">Email</label>
                                <input type="email" class="form-control" id="editEmail" name="email" required>
                            </div>
                            <div class="col-md-6">
                                <label for="editFirstName" class="form-label">First Name</label>
                                <input type="text" class="form-control" id="editFirstName" name="firstName" required>
                            </div>
                            <div class="col-md-6">
                                <label for="editLastName" class="form-label">Last Name</label>
                                <input type="text" class="form-control" id="editLastName" name="lastName" required>
                            </div>
                            <div class="col-md-6">
                                <label for="editPhone" class="form-label">Phone</label>
                                <input type="tel" class="form-control" id="editPhone" name="phone">
                            </div>
                            <div class="col-md-6">
                                <label for="editDateOfBirth" class="form-label">Date of Birth</label>
                                <input type="date" class="form-control" id="editDateOfBirth" name="dateOfBirth">
                            </div>
                            <div class="col-md-6">
                                <label for="editPassword" class="form-label">Password (leave blank to keep unchanged)</label>
                                <input type="password" class="form-control" id="editPassword" name="password" placeholder="New password">
                            </div>
                            <div class="col-12">
                                <label for="editBio" class="form-label">Bio</label>
                                <textarea class="form-control" id="editBio" name="bio" rows="3" placeholder="Tell us about yourself..."></textarea>
                            </div>
                        </div>
                        <input type="hidden" name="role" value="admin">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="edit_admin" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/admin-main.js"></script>
    <script>
        function editAdmin(adminId) {
            // Fetch admin data via AJAX to populate modal
            fetch('get-user.php?id=' + adminId)
                .then(response => response.json())
                .then(user => {
                    if (user && user.role === 'admin') {
                        document.getElementById('editAdminId').value = user.id;
                        document.getElementById('editUsername').value = user.username;
                        document.getElementById('editEmail').value = user.email;
                        document.getElementById('editFirstName').value = user.first_name || '';
                        document.getElementById('editLastName').value = user.last_name || '';
                        document.getElementById('editPhone').value = user.phone || '';
                        document.getElementById('editDateOfBirth').value = user.date_of_birth || '';
                        document.getElementById('editBio').value = user.bio || '';
                        new bootstrap.Modal(document.getElementById('editAdminModal')).show();
                    } else {
                        alert('Admin not found or access denied.');
                    }
                })
                .catch(error => console.error('Error:', error));
        }

        function deleteAdmin(adminId) {
            if (confirm('Are you sure you want to delete this admin?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = '<input type="hidden" name="user_id" value="' + adminId + '"><input type="hidden" name="delete_admin" value="1">';
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>
