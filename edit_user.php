<?php
session_start();
require 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$user_id = (int)$_GET['id'];
$stmt = $conn->prepare("SELECT username, email, full_name FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $full_name = trim($_POST['full_name']);
    $password = $_POST['password'];

    if (empty($username) || empty($email)) {
        $error = "Username and email are required.";
    } else {
        if (!empty($password)) {
            $password_hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $conn->prepare("UPDATE users SET username = ?, email = ?, full_name = ?, password_hash = ? WHERE id = ?");
            $stmt->bind_param("ssssi", $username, $email, $full_name, $password_hash, $user_id);
        } else {
            $stmt = $conn->prepare("UPDATE users SET username = ?, email = ?, full_name = ? WHERE id = ?");
            $stmt->bind_param("sssi", $username, $email, $full_name, $user_id);
        }
        if ($stmt->execute()) {
            $success = "User updated successfully.";
        } else {
            $error = "Error updating user: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - InnovaBridge</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="navbar">
        <h3>InnovaBridge Admin Panel</h3>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
    <div class="container">
        <div class="card">
            <h1>Edit User</h1>
            <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
            <?php if (isset($success)) echo "<p style='color: green;'>$success</p>"; ?>
            <form method="POST">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <input type="text" id="full_name" name="full_name" class="clear all code in frame css html phpontrol" value="<?php echo htmlspecialchars($user['full_name'] ?: ''); ?>">
                </div>
                <div class="form-group">
                    <label for="password">New Password (leave blank to keep unchanged)</label>
                    <input type="password" id="password" name="password" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary">Update User</button>
            </form>
            <a href="manage_users.php" class="btn btn-primary" style="margin-top: 20px;">Back to Users</a>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>