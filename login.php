<?php
session_start();
$pageTitle = 'Login / Register';
require_once 'config.php';
require_once 'includes/functions.php';

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit;
}

// Handle form submission
$loginError = '';
$registerError = '';
$registerSuccess = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mode = $_POST['mode'] ?? 'login';
    if ($mode === 'login') {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            $loginError = 'Please fill in all fields.';
        } else {
            $user = authenticateUser($db, $username, $password);
            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                if ($user['role'] === 'admin') {
                    header('Location: admin/index.php'); // Admin dashboard
                    exit;
                } else {
                    header('Location: index.php');
                    exit;
                }
            } else {
                $loginError = 'Invalid username or password.';
            }
        }
    } elseif ($mode === 'register') {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $email = trim($_POST['email'] ?? '');
        $firstName = trim($_POST['firstName'] ?? '');
        $lastName = trim($_POST['lastName'] ?? '');

        if (empty($username) || empty($password) || empty($email) || empty($firstName) || empty($lastName)) {
            $registerError = 'Please fill in all fields.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $registerError = 'Invalid email format.';
        } elseif (strlen($password) < 6) {
            $registerError = 'Password must be at least 6 characters.';
        } else {
            // Check if username or email exists
            $stmt = $db->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $email]);
            if ($stmt->fetch()) {
                $registerError = 'Username or email already exists.';
            } else {
                // Store plain text password
                $plainPassword = $password;

                // Insert new user
                $stmt = $db->prepare("INSERT INTO users (username, email, first_name, last_name, password, role, created_at) VALUES (?, ?, ?, ?, ?, 'user', NOW())");
                if ($stmt->execute([$username, $email, $firstName, $lastName, $plainPassword])) {
                    $registerSuccess = 'Registration successful! Please log in.';
                } else {
                    $registerError = 'Registration failed. Please try again.';
                }
            }
        }
    }
}

$isRegister = isset($_GET['register']) || !empty($registerSuccess);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Animated Role-Based Login/Register - Bookly</title>
  <link rel="icon" type="image/jpeg" href="logo1.png" />
  <link rel="stylesheet" href="css/login-style.css" />
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>
</head>
<body>
  <div class="box">
    <div class="login">
      <div class="loginBx" id="formBox">
        <h2 id="formTitle">
          <i class="fa-solid fa-right-to-bracket"></i> Login <i class="fa-solid fa-heart"></i>
        </h2>
        <form method="POST" id="loginForm">
          <input type="hidden" name="mode" id="mode" value="login">
          <input type="text" id="username" name="username" placeholder="Username" required class="fade-in" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" />
          <div class="password-container">
            <input type="password" id="password" name="password" placeholder="Password" required class="fade-in" />
            <i class="fa-solid fa-eye" id="togglePassword" style="cursor: pointer; position: absolute; right: 20px; top: 50%; transform: translateY(-50%); color: #667eea;"></i>
          </div>
          <div id="registerFields" style="display: none;">
            <input type="text" id="firstName" name="firstName" placeholder="First Name" class="fade-in" value="<?php echo htmlspecialchars($_POST['firstName'] ?? ''); ?>" />
            <input type="text" id="lastName" name="lastName" placeholder="Last Name" class="fade-in" value="<?php echo htmlspecialchars($_POST['lastName'] ?? ''); ?>" />
            <input type="email" id="email" name="email" placeholder="Email" class="fade-in" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" />
          </div>
          <input type="submit" id="submitBtn" value="Sign in" class="fade-in" />
        </form>
        <div class="social-login">
          <button type="button" id="googleBtn" class="google-btn">
            <i class="fa-brands fa-google"></i>
          </button>
          <button type="button" id="facebookBtn" class="facebook-btn">
            <i class="fa-brands fa-facebook"></i>
          </button>
        </div>
        <div class="group">
          <a href="#" id="toggleForm">Sign up</a>
        </div>
      </div>
    </div>
  </div>


<script>
let isLogin = true;
const usernameInput = document.getElementById('username');
const passwordInput = document.getElementById('password');
const submitBtn = document.getElementById('submitBtn');
const toggleFormLink = document.getElementById('toggleForm');
const formTitle = document.getElementById('formTitle');
const togglePassword = document.getElementById('togglePassword');
const googleBtn = document.getElementById('googleBtn');
const facebookBtn = document.getElementById('facebookBtn');
const modeInput = document.getElementById('mode');
const registerFields = document.getElementById('registerFields');

googleBtn.addEventListener('click', function (e) {
  e.preventDefault();
  alert('Social login coming soon!');
});

facebookBtn.addEventListener('click', function (e) {
  e.preventDefault();
  alert('Social login coming soon!');
});

toggleFormLink.addEventListener('click', function (e) {
  e.preventDefault();
  isLogin = !isLogin;
  formTitle.innerHTML = isLogin
    ? '<i class="fa-solid fa-right-to-bracket"></i> Login <i class="fa-solid fa-heart"></i>'
    : '<i class="fa-solid fa-user-plus"></i> Register <i class="fa-solid fa-heart"></i>';
  submitBtn.value = isLogin ? 'Sign in' : 'Register';
  modeInput.value = isLogin ? 'login' : 'register';
  registerFields.style.display = isLogin ? 'none' : 'block';
  this.textContent = isLogin ? 'Sign up' : 'Back to Login';
  clearInputs();
});

togglePassword.addEventListener('click', function () {
  if (passwordInput.type === 'password') {
    passwordInput.type = 'text';
    this.classList.remove('fa-eye');
    this.classList.add('fa-eye-slash');
  } else {
    passwordInput.type = 'password';
    this.classList.remove('fa-eye-slash');
    this.classList.add('fa-eye');
  }
});

function clearInputs() {
  passwordInput.value = '';
  document.getElementById('firstName').value = '';
  document.getElementById('lastName').value = '';
  document.getElementById('email').value = '';
}

// Show errors if any
<?php if ($loginError || $registerError): ?>
  document.getElementById('formBox').classList.add('shake');
  setTimeout(() => document.getElementById('formBox').classList.remove('shake'), 500);
  alert('<?php echo htmlspecialchars($loginError ?: $registerError); ?>');
<?php endif; ?>
<?php if ($registerSuccess): ?>
  alert('<?php echo htmlspecialchars($registerSuccess); ?>');
  isLogin = true;
  toggleFormLink.textContent = 'Sign up';
  formTitle.innerHTML = '<i class="fa-solid fa-right-to-bracket"></i> Login <i class="fa-solid fa-heart"></i>';
  submitBtn.value = 'Sign in';
  modeInput.value = 'login';
  registerFields.style.display = 'none';
<?php endif; ?>
</script>
</body>
</html>
