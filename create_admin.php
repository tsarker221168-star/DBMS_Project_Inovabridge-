<?php
require 'db.php';

$username = 'admin_user';
$email = 'admin@example.com';
$password = 'SecurePass123!';
$role = 'super_admin';

// Generate password hash
$password_hash = password_hash($password, PASSWORD_BCRYPT);

// Insert into admins table
$stmt = $conn->prepare("INSERT INTO admins (username, email, password_hash, role) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $username, $email, $password_hash, $role);

if ($stmt->execute()) {
    echo "Admin user created successfully. Username: admin_user, Password: SecurePass123!";
} else {
    echo "Error: " . $stmt->error;
}
$stmt->close();
$conn->close();
?>