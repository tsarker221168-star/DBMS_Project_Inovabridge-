<?php
session_start();

$host = "localhost";
$user = "root";
$password = "";
$dbname = "adi";

// Enable detailed error reporting and logging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
ini_set('log_errors', 1);
ini_set('error_log', 'C:\xampp\php\logs\php_error.log');

// Database connection with detailed error
$conn = mysqli_connect($host, $user, $password, $dbname);
if (!$conn) {
    $error = "Database connection failed: " . mysqli_connect_error() . " at " . date('Y-m-d H:i:s');
    error_log($error);
    die("<script>alert('$error'); window.location.href = 'index.php';</script>");
}

// Handle Sign Up
if (isset($_POST['signup'])) {
    $name = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role = trim($_POST['role'] ?? 'student');

    if (empty($name) || empty($email) || empty($password)) {
        echo "<script>alert('All fields are required.'); window.location.href = '#'; </script>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email format.'); window.location.href = '#'; </script>";
    } else {
        $pass_hash = password_hash($password, PASSWORD_DEFAULT);
        $checkStmt = $conn->prepare("SELECT email FROM users WHERE email = ?");
        $checkStmt->bind_param("s", $email);
        $checkStmt->execute();
        $result = $checkStmt->get_result();
        if ($result->num_rows > 0) {
            echo "<script>alert('Email already registered!'); window.location.href = '#'; </script>";
        } else {
            $insertStmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            $insertStmt->bind_param("ssss", $name, $email, $pass_hash, $role);
            if ($insertStmt->execute()) {
                $_SESSION['user'] = $name;
                $_SESSION['user_email'] = $email;
                $_SESSION['role'] = $role;
                error_log("Signup Success - User: $name, Role: $role at " . date('Y-m-d H:i:s'));
                echo "<script>alert('Registration successful!'); window.location.href = 'dashboard.php';</script>";
            } else {
                $error = "Insert failed: " . $insertStmt->error . " at " . date('Y-m-d H:i:s');
                error_log($error);
                echo "<script>alert('Error registering user: $error'); window.location.href = '#'; </script>";
            }
            $insertStmt->close();
        }
        $checkStmt->close();
    }
}

// Handle Login
if (isset($_POST['login'])) {
    $email = trim($_POST['login_email'] ?? '');
    $pass = trim($_POST['login_password'] ?? '');

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    if ($stmt === false) {
        $error = "Prepare failed: " . $conn->error . " at " . date('Y-m-d H:i:s');
        error_log($error);
        echo "<script>alert('$error'); window.location.href = '#'; </script>";
    } else {
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            if (password_verify($pass, $row['password'])) {
                $_SESSION['user'] = $row['name'];
                $_SESSION['user_email'] = $row['email'];
                $_SESSION['role'] = $row['role'];
                error_log("Login Success - User: {$row['name']}, Role: {$row['role']} at " . date('Y-m-d H:i:s'));
                echo "<script>alert('Login successful!'); window.location.href = 'dashboard.php';</script>";
            } else {
                echo "<script>alert('Incorrect password!'); window.location.href = '#'; </script>";
            }
        } else {
            echo "<script>alert('Email not registered!'); window.location.href = '#'; </script>";
        }
        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>InnovaBridge</title>
    <link rel="stylesheet" href="index.css">
    <style>
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.4);
            justify-content: center;
            align-items: center;
        }
        .modal-content {
            background-color:rgb(78, 14, 180);
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 400px;
            border-radius: 5px;
        }
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }
        input, select, button {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            background-color: #1e293b;
            color: white;
            cursor: pointer;
        }
        button:hover {
            background-color: #334155;
        }
        .hero {
            text-align: center;
            padding: 50px 20px;
            background-color: #001f3f; /* navy blue */
            color: white; /* Text color white for contrast */
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #1e293b;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        .btn:hover {
            background-color: #334155;
        }
    </style>
</head>
<body>
    <header>
        <div class="container navbar">
            <div class="logo"><h1>InnovaBridge</h1></div>
            <nav>
                <a onclick="openModal('loginModal')">Login</a>
                <a onclick="openModal('signupModal')">Sign Up</a>
                <a href="expert.php">Contact</a>
                <a href="features.php">Features</a>
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <a href="vote_results.php">Vote Chart</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <section class="hero">
        <div class="container">
            <h2>Welcome to InnovaBridge</h2>
            <p>Where student innovations meet real-world industries.</p>
            <a href="features.php" class="btn">Get Started</a>
        </div>
    </section>
    <div id="loginModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('loginModal')">×</span>
            <h3>Login</h3>
            <form method="POST" action="">
                <input type="email" name="login_email" placeholder="Email" required>
                <input type="password" name="login_password" placeholder="Password" required>
                <button type="submit" name="login">Login</button>
            </form>
        </div>
    </div>
    <div id="signupModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('signupModal')">×</span>
            <h3>Sign Up</h3>
            <form method="POST" action="">
                <input type="text" name="fullname" placeholder="Full Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <select name="role" required>
                    <option value="student">Student</option>
                    <option value="judge">Judge</option>
                    <option value="admin">Admin</option>
                </select>
                <button type="submit" name="signup">Register</button>
            </form>
        </div>
    </div>
    <footer id="footer">
        <div class="container">
            <p>© 2025 InnovaBridge. All rights reserved.</p>
            <p>📍 123 Innovation Road, Dhaka</p>
            <p>📞 +8801234567890</p>
            <p>✉ info@innovabridge.com</p>
        </div>
    </footer>
    <script>
        function openModal(id) {
            document.getElementById(id).style.display = 'flex';
        }
        function closeModal(id) {
            document.getElementById(id).style.display = 'none';
        }
        window.onclick = function(e) {
            ['loginModal', 'signupModal'].forEach(id => {
                if (e.target.id === id) {
                    document.getElementById(id).style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>