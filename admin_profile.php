<?php
$pageTitle = 'Admin Profile';
require_once 'config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

$user = getCurrentUser($db);
if (!$user || $user['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$cartCount = 0; // Admins don't have cart
$wishlistCount = 0; // Admins don't have wishlist

// Handle profile update
$message = '';
$messageType = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $firstName = trim($_POST['firstName'] ?? '');
    $lastName = trim($_POST['lastName'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $dateOfBirth = $_POST['dateOfBirth'] ?? '';
    $bio = trim($_POST['bio'] ?? '');

    if (empty($firstName) || empty($lastName) || empty($email)) {
        $message = 'Please fill in all required fields.';
        $messageType = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email address.';
        $messageType = 'error';
    } else {
        // Check if email is already taken by another user
        $stmt = $db->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->execute([$email, $user['id']]);
        if ($stmt->fetch()) {
            $message = 'Email address is already in use.';
            $messageType = 'error';
        } else {
            // Update user profile
            $stmt = $db->prepare("UPDATE users SET first_name = ?, last_name = ?, email = ?, phone = ?, date_of_birth = ?, bio = ? WHERE id = ?");
            $stmt->execute([$firstName, $lastName, $email, $phone, $dateOfBirth, $bio, $user['id']]);

            $message = 'Profile updated successfully!';
            $messageType = 'success';

            // Refresh user data
            $user = getCurrentUser($db);
        }
    }
}

// Get admin statistics
$usersManaged = 0;
$productsManaged = 0;
$memberSince = date('Y', strtotime($user['created_at'] ?? 'now'));

// Count users managed (total users)
$stmt = $db->prepare("SELECT COUNT(*) as total FROM users WHERE role != 'admin'");
$stmt->execute();
$result = $stmt->fetch();
$usersManaged = $result['total'];

// Count products managed
$stmt = $db->prepare("SELECT COUNT(*) as total FROM products");
$stmt->execute();
$result = $stmt->fetch();
$productsManaged = $result['total'];
?>

<?php include 'includes/header.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Admin Profile</h4>
                </div>
                <div class="card-body">
                    <?php if ($message): ?>
                        <div class="alert alert-<?php echo $messageType === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
                            <?php echo htmlspecialchars($message); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Profile Picture Section -->
                    <div class="text-center mb-4">
                        <div class="position-relative d-inline-block">
                            <img id="profileImage" src="<?php echo htmlspecialchars($user['avatar'] ?: 'images/main-logo.png'); ?>" alt="Profile Picture"
                                 class="rounded-circle border" width="120" height="120" style="object-fit: cover;">
                        </div>
                    </div>

                    <!-- Profile Form -->
                    <form method="POST" action="">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="firstName" class="form-label">First Name</label>
                                <input type="text" class="form-control" id="firstName" name="firstName" value="<?php echo htmlspecialchars($user['first_name'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="lastName" class="form-label">Last Name</label>
                                <input type="text" class="form-control" id="lastName" name="lastName" value="<?php echo htmlspecialchars($user['last_name'] ?? ''); ?>" required>
                            </div>
                            <div class="col-12">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" value="<?php echo htmlspecialchars($user['username']); ?>" readonly>
                                <small class="text-muted">Username cannot be changed</small>
                            </div>
                            <div class="col-12">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="dateOfBirth" class="form-label">Date of Birth</label>
                                <input type="date" class="form-control" id="dateOfBirth" name="dateOfBirth" value="<?php echo htmlspecialchars($user['date_of_birth'] ?? ''); ?>">
                            </div>
                            <div class="col-12">
                                <label for="bio" class="form-label">Bio</label>
                                <textarea class="form-control" id="bio" name="bio" rows="3" placeholder="Tell us about yourself..."><?php echo htmlspecialchars($user['bio'] ?? ''); ?></textarea>
                            </div>
                            <div class="col-12">
                                <label for="role" class="form-label">Role</label>
                                <input type="text" class="form-control" id="role" value="Admin" readonly>
                                <small class="text-muted">Role is fixed for admins</small>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" name="update_profile" class="btn btn-success">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Account Statistics -->
            <div class="card shadow mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Admin Statistics</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-4">
                            <div class="p-3">
                                <h3 class="text-primary mb-1"><?php echo $usersManaged; ?></h3>
                                <p class="text-muted mb-0">Users Managed</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3">
                                <h3 class="text-success mb-1"><?php echo $productsManaged; ?></h3>
                                <p class="text-muted mb-0">Products Managed</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3">
                                <h3 class="text-warning mb-1"><?php echo $memberSince; ?></h3>
                                <p class="text-muted mb-0">Admin Since</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
