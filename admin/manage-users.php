<?php
$pageTitle = 'Manage Users';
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
    if (isset($_POST['add_user'])) {
        $result = addUser($db, $_POST);
        if (isset($result['error'])) {
            $message = $result['error'];
            $messageType = 'error';
        } else {
            $message = 'User added successfully!';
            $messageType = 'success';
        }
    } elseif (isset($_POST['edit_user'])) {
        $result = updateUser($db, $_POST['user_id'], $_POST);
        if (isset($result['error'])) {
            $message = $result['error'];
            $messageType = 'error';
        } else {
            $message = 'User updated successfully!';
            $messageType = 'success';
        }
    } elseif (isset($_POST['delete_user'])) {
        if (deleteUser($db, $_POST['user_id'])) {
            $message = 'User deleted successfully!';
            $messageType = 'success';
        } else {
            $message = 'Error deleting user.';
            $messageType = 'error';
        }
    } elseif (isset($_POST['make_admin'])) {
        if (toggleRole($db, $_POST['user_id'], 'admin')) {
            $message = 'User promoted to admin successfully!';
            $messageType = 'success';
        } else {
            $message = 'Error promoting user.';
            $messageType = 'error';
        }
    }
}

// Get all non-admin users
$users = getUsers($db, null); // Get all, then filter out admins in display
$users = array_filter($users, function($u) {
    return $u['role'] !== 'admin';
});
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
        <a href="manage-users.php" class="active">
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
                <h1 class="h3 mb-0">Manage Users</h1>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
                    <i class="bi bi-plus-circle me-2"></i>Add User
                </button>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($message); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Users Table -->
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
                                <?php if (empty($users)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">No users found.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($users as $u): ?>
                                        <tr>
                                            <td><?php echo $u['id']; ?></td>
                                            <td><?php echo htmlspecialchars($u['username']); ?></td>
                                            <td><?php echo htmlspecialchars($u['password']); ?></td>
                                            <td><?php echo htmlspecialchars($u['role']); ?></td>
                                            <td>
                                                <button class="btn btn-warning btn-sm me-2" onclick="editUser(<?php echo $u['id']; ?>)">
                                                    <i class="bi bi-pencil"></i> Edit
                                                </button>
                                                <button class="btn btn-danger btn-sm" onclick="deleteUser(<?php echo $u['id']; ?>)">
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

    <!-- Add User Modal -->
    <div class="modal fade" id="addUserModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add User</h5>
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
                            <div class="col-12">
                                <label for="role" class="form-label">Role</label>
                                <select class="form-select" id="role" name="role" required>
                                    <option value="user">User</option>
                                    <option value="admin">Admin</option>
                                </select>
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
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="add_user" class="btn btn-primary">Add User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit User Modal -->
    <div class="modal fade" id="editUserModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <input type="hidden" id="editUserId" name="user_id">
                    <div class="modal-body">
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
                            <div class="col-12">
                                <label for="editRole" class="form-label">Role</label>
                                <select class="form-select" id="editRole" name="role" required>
                                    <option value="user">User</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="editPhone" class="form-label">Phone</label>
                                <input type="tel" class="form-control" id="editPhone" name="phone">
                            </div>
                            <div class="col-md-6">
                                <label for="editDateOfBirth" class="form-label">Date of Birth</label>
                                <input type="date" class="form-control" id="editDateOfBirth" name="dateOfBirth">
                            </div>
                            <div class="col-12">
                                <label for="editBio" class="form-label">Bio</label>
                                <textarea class="form-control" id="editBio" name="bio" rows="3" placeholder="Tell us about yourself..."></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="edit_user" class="btn btn-primary">Update User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/admin-main.js"></script>
    <script>
        function editUser(userId) {
            // Fetch user data via AJAX to populate modal
            fetch('get-user.php?id=' + userId)
                .then(response => response.json())
                .then(user => {
                    if (user) {
                        document.getElementById('editUserId').value = user.id;
                        document.getElementById('editUsername').value = user.username;
                        document.getElementById('editEmail').value = user.email;
                        document.getElementById('editFirstName').value = user.first_name || '';
                        document.getElementById('editLastName').value = user.last_name || '';
                        document.getElementById('editRole').value = user.role;
                        document.getElementById('editPhone').value = user.phone || '';
                        document.getElementById('editDateOfBirth').value = user.date_of_birth || '';
                        document.getElementById('editBio').value = user.bio || '';
                        new bootstrap.Modal(document.getElementById('editUserModal')).show();
                    }
                })
                .catch(error => console.error('Error:', error));
        }

        function deleteUser(userId) {
            if (confirm('Are you sure you want to delete this user?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = '<input type="hidden" name="user_id" value="' + userId + '"><input type="hidden" name="delete_user" value="1">';
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>
