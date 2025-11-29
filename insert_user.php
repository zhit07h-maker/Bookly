<?php
require_once 'config.php';

$username = 'testuser';
$password = 'testpass';
$email = 'test@example.com';
$firstName = 'Test';
$lastName = 'User';

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = $db->prepare("INSERT INTO users (username, password, role, first_name, last_name, email) VALUES (?, ?, 'user', ?, ?, ?)");
$stmt->execute([$username, $hashedPassword, $firstName, $lastName, $email]);

echo "User inserted: username: $username, password: $password\n";
?>
