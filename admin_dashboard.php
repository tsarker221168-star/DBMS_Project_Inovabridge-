<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - InnovaBridge</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="navbar">
        <h3>InnovaBridge Admin Panel</h3>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
    <div class="container">
        <div class="card">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</h1>
            <p>Role: <?php echo htmlspecialchars($_SESSION['admin_role']); ?></p>
            <h2>Admin Actions</h2>
            <div class="dashboard-grid">
                <div class="dashboard-item">
                    <h3>Manage Users</h3>
                    <p>View and edit user accounts.</p>
                    <a href="manage_users.php">Go to Users</a>
                </div>
                <div class="dashboard-item">
                    <h3>Manage Projects</h3>
                    <p>Oversee project details and status.</p>
                    <a href="manage_projects.php">Go to Projects</a>
                </div>
                <div class="dashboard-item">
                    <h3>View Reports</h3>
                    <p>Access system reports and analytics.</p>
                    <a href="view_reports.php">Go to Reports</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>