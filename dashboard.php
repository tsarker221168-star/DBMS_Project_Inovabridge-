<?php
session_start();

if (!isset($_SESSION['user_email'])) {
    header("Location: index.php");
    exit();
}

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

$conn = mysqli_connect($host, $user, $password, $dbname);
if (!$conn) {
    $error = "Database connection failed: " . mysqli_connect_error() . " at " . date('Y-m-d H:i:s');
    error_log($error);
    die("<script>alert('$error'); window.location.href = 'index.php';</script>");
}

// Handle application submission
if (isset($_POST['apply'])) {
    $application_type = $_POST['application_type'] ?? '';
    $description = mysqli_real_escape_string($conn, $_POST['description'] ?? '');
    $user_email = $_SESSION['user_email'];

    if ($_SESSION['role'] === 'student' && $application_type === 'volunteer') {
        $stmt = $conn->prepare("INSERT INTO applications (user_email, application_type, description, status) VALUES (?, ?, ?, 'Pending')");
        $stmt->bind_param("sss", $user_email, $application_type, $description);
    } elseif ($_SESSION['role'] === 'admin' && $application_type === 'government') {
        $stmt = $conn->prepare("INSERT INTO applications (user_email, application_type, description, status) VALUES (?, ?, ?, 'Pending')");
        $stmt->bind_param("sss", $user_email, $application_type, $description);
    } else {
        echo "<script>alert('Invalid application type or role!'); window.location.href = '#'; </script>";
        $stmt = null;
    }

    if ($stmt !== null && $stmt->execute()) {
        echo "<script>alert('Application submitted successfully!'); window.location.href = '#'; </script>";
    } elseif ($stmt !== null) {
        echo "<script>alert('Error submitting application!'); window.location.href = '#'; </script>";
    }
    if ($stmt !== null) $stmt->close();
}

// Fetch existing data based on role (unchanged from previous version)
if ($_SESSION['role'] === 'admin') {
    $projectStmt = $conn->prepare("SELECT * FROM projects ORDER BY submitted_at DESC");
    $projectStmt->execute();
    $projectResult = $projectStmt->get_result();

    $ticketStmt = $conn->prepare("SELECT * FROM tickets ORDER BY created_at DESC");
    $ticketStmt->execute();
    $ticketResult = $ticketStmt->get_result();
} elseif ($_SESSION['role'] === 'judge') {
    $projectStmt = $conn->prepare("SELECT * FROM projects ORDER BY submitted_at DESC");
    $projectStmt->execute();
    $projectResult = $projectStmt->get_result();

    $ticketStmt = $conn->prepare("SELECT * FROM tickets WHERE ticket_type = 'Review' ORDER BY created_at DESC");
    $ticketStmt->execute();
    $ticketResult = $ticketStmt->get_result();
} else { // Student
    $user_email = $_SESSION['user_email'];
    $projectStmt = $conn->prepare("SELECT * FROM projects WHERE user_email = ? ORDER BY submitted_at DESC");
    $projectStmt->bind_param("s", $user_email);
    $projectStmt->execute();
    $projectResult = $projectStmt->get_result();

    $ticketStmt = $conn->prepare("SELECT * FROM tickets WHERE ticket_type = 'AdminEvent' AND status = 'Available' ORDER BY created_at DESC");
    $ticketStmt->execute();
    $ticketResult = $ticketStmt->get_result();

    // Calculate student mark count
    $total_marks = 0;
    $markStmt = $conn->prepare("SELECT COALESCE(SUM(marks), 0) as total_marks FROM projects WHERE user_email = ?");
    if ($markStmt === false) {
        $error = "Prepare failed: " . $conn->error . " at " . date('Y-m-d H:i:s');
        error_log($error);
    } else {
        $markStmt->bind_param("s", $user_email);
        if ($markStmt->execute()) {
            $markResult = $markStmt->get_result();
            $markData = $markResult->fetch_assoc();
            $total_marks = $markData['total_marks'] * 0.5;
        } else {
            $error = "Execute failed: " . $markStmt->error . " at " . date('Y-m-d H:i:s');
            error_log($error);
        }
        $markStmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>InnovaBridge Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #1E90FF; /* Changed from #f0f2f5 to dodger blue */
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #333; /* Ensure text is readable against blue background */
        }
        .dashboard {
            background: white; /* Kept white for contrast */
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 80%;
            max-width: 800px;
        }
        h2 {
            color: #333;
            margin-bottom: 10px;
        }
        .info {
            background: #e6f3fa;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .panel {
            margin-top: 20px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
        }
        .form-group input, .form-group textarea, .form-group select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            background-color: #f8f9fa; /* Light gray background for inputs to stand out */
        }
        .form-group button {
            background-color: #1e293b;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .form-group button:hover {
            background-color: #334155;
        }
        .projects-table, .tickets-table, .applications-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .projects-table th, .projects-table td, .tickets-table th, .tickets-table td, .applications-table th, .applications-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .projects-table th, .tickets-table th, .applications-table th {
            background-color: #1e293b;
            color: white;
        }
        .logout {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: #dc3545;
            color: white;
            padding: 5px 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .logout:hover {
            background-color: #c82333;
        }
        .profile {
            margin-top: 20px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>
    <button class="logout" onclick="window.location.href='logout.php'">Logout</button>
    <div class="dashboard">
        <h2>InnovaBridge Dashboard</h2>
        <div class="info">
            <h3>Welcome, <?php echo htmlspecialchars($_SESSION['user']); ?>!</h3>
            <p>You are logged in as <?php echo htmlspecialchars($_SESSION['role']); ?>.</p>
            <?php if ($_SESSION['role'] === 'student'): ?>
                <p><strong>Total Marks (x0.5):</strong> <?php echo htmlspecialchars($total_marks); ?></p>
            <?php endif; ?>
        </div>
        <div class="panel">
            <?php if ($_SESSION['role'] === 'student'): ?>
                <h3>Student Panel</h3>
                <p>Here you can submit projects, buy tickets, track projects, vote, and apply for volunteer roles.</p>
                
                <!-- Project Submission Form -->
                <div class="form-group">
                    <h4>Submit a Project</h4>
                    <form method="POST" action="">
                        <label for="project_name">Project Name:</label>
                        <input type="text" id="project_name" name="project_name" required>
                        <label for="description">Description:</label>
                        <textarea id="description" name="description" rows="4" required></textarea>
                        <button type="submit" name="submit_project">Submit Project</button>
                    </form>
                </div>

                <!-- View Submissions (Track Projects) -->
                <div class="form-group">
                    <h4>Track Your Projects</h4>
                    <?php if (mysqli_num_rows($projectResult) > 0): ?>
                        <table class="projects-table">
                            <tr>
                                <th>Project Name</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Submitted At</th>
                                <th>Marks</th>
                            </tr>
                            <?php while ($row = mysqli_fetch_assoc($projectResult)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['project_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['description']); ?></td>
                                    <td><?php echo htmlspecialchars($row['status']); ?></td>
                                    <td><?php echo htmlspecialchars($row['submitted_at']); ?></td>
                                    <td><?php echo htmlspecialchars($row['marks'] ?? 'N/A'); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </table>
                    <?php else: ?>
                        <p>No projects submitted yet.</p>
                    <?php endif; ?>
                </div>

                <!-- Buy Ticket for Running Events -->
                <div class="form-group">
                    <h4>Running Events - Buy Ticket</h4>
                    <?php if (mysqli_num_rows($ticketResult) > 0): ?>
                        <table class="tickets-table">
                            <tr>
                                <th>Event</th>
                                <th>Date & Time</th>
                                <th>Location</th>
                                <th>Price (BDT)</th>
                                <th>Coupon</th>
                                <th>Action</th>
                            </tr>
                            <?php while ($row = mysqli_fetch_assoc($ticketResult)): ?>
                                <?php
                                $desc_lines = explode("\n", $row['ticket_description']);
                                $date_time = $location = $price = $coupon = '';
                                foreach ($desc_lines as $line) {
                                    if (strpos($line, 'Date & Time:') === 0) $date_time = trim(str_replace('Date & Time:', '', $line));
                                    if (strpos($line, 'Location:') === 0) $location = trim(str_replace('Location:', '', $line));
                                    if (strpos($line, 'Ticket Price:') === 0) $price = trim(str_replace('Ticket Price:', '', $line));
                                    if (strpos($line, 'Coupon Code:') === 0) $coupon = trim(str_replace('Coupon Code:', '', $line));
                                }
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars(str_replace('Event: ', '', $row['ticket_subject'])); ?></td>
                                    <td><?php echo htmlspecialchars($date_time); ?></td>
                                    <td><?php echo htmlspecialchars($location); ?></td>
                                    <td><?php echo htmlspecialchars($price); ?></td>
                                    <td><?php echo htmlspecialchars($coupon ?: 'N/A'); ?></td>
                                    <td>
                                        <form method="POST" action="">
                                            <input type="hidden" name="ticket_id" value="<?php echo htmlspecialchars($row['id']); ?>">
                                            <button type="submit" name="buy_ticket">Buy Ticket</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </table>
                    <?php else: ?>
                        <p>No running events available.</p>
                    <?php endif; ?>
                </div>

                <!-- Vote on Another Project -->
                <div class="form-group">
                    <h4>Vote on Another Project</h4>
                    <form method="POST" action="">
                        <label for="project_id">Select Project to Vote:</label>
                        <select name="project_id" required>
                            <?php
                            $otherProjectsStmt = $conn->prepare("SELECT id, project_name FROM projects WHERE user_email != ?");
                            $otherProjectsStmt->bind_param("s", $user_email);
                            $otherProjectsStmt->execute();
                            $otherProjectsResult = $otherProjectsStmt->get_result();
                            while ($proj = $otherProjectsResult->fetch_assoc()) {
                                echo "<option value='" . htmlspecialchars($proj['id']) . "'>" . htmlspecialchars($proj['project_name']) . "</option>";
                            }
                            $otherProjectsStmt->close();
                            ?>
                        </select>
                        <button type="submit" name="vote_project">Submit Vote</button>
                    </form>
                </div>

                <!-- Apply for Volunteer Role -->
                <div class="form-group">
                    <h4>Apply for Volunteer Role</h4>
                    <form method="POST" action="">
                        <input type="hidden" name="application_type" value="volunteer">
                        <label for="description">Why do you want to volunteer? (Max 500 characters)</label>
                        <textarea id="description" name="description" rows="4" maxlength="500" required></textarea>
                        <button type="submit" name="apply">Submit Application</button>
                    </form>
                </div>

                <!-- View Applications -->
                <div class="form-group">
                    <h4>Your Applications</h4>
                    <?php
                    $appStmt = $conn->prepare("SELECT application_type, description, status, submitted_at FROM applications WHERE user_email = ? ORDER BY submitted_at DESC");
                    $appStmt->bind_param("s", $user_email);
                    $appStmt->execute();
                    $appResult = $appStmt->get_result();
                    if (mysqli_num_rows($appResult) > 0): ?>
                        <table class="applications-table">
                            <tr>
                                <th>Type</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Submitted At</th>
                            </tr>
                            <?php while ($row = $appResult->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['application_type']); ?></td>
                                    <td><?php echo htmlspecialchars($row['description']); ?></td>
                                    <td><?php echo htmlspecialchars($row['status']); ?></td>
                                    <td><?php echo htmlspecialchars($row['submitted_at']); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </table>
                    <?php else: ?>
                        <p>No applications submitted yet.</p>
                    <?php endif;
                    $appStmt->close(); ?>
                </div>

                <!-- My Profile -->
                <div class="profile">
                    <h4>My Profile</h4>
                    <p><strong>Name:</strong> <?php echo htmlspecialchars($_SESSION['user']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
                    <p><strong>Role:</strong> <?php echo htmlspecialchars($_SESSION['role']); ?></p>
                </div>
            <?php elseif ($_SESSION['role'] === 'judge'): ?>
                <h3>Judge Panel</h3>
                <p>Here you can review projects and book e-tickets for reviews.</p>

                <!-- View All Projects for Review -->
                <div class="form-group">
                    <h4>All Projects</h4>
                    <?php if (mysqli_num_rows($projectResult) > 0): ?>
                        <table class="projects-table">
                            <tr>
                                <th>Project Name</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Submitted By</th>
                                <th>Submitted At</th>
                            </tr>
                            <?php while ($row = mysqli_fetch_assoc($projectResult)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['project_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['description']); ?></td>
                                    <td><?php echo htmlspecialchars($row['status']); ?></td>
                                    <td><?php
                                        $userStmt = $conn->prepare("SELECT name FROM users WHERE email = ?");
                                        $userStmt->bind_param("s", $row['user_email']);
                                        $userStmt->execute();
                                        $userResult = $userStmt->get_result();
                                        $user = $userResult->fetch_assoc();
                                        echo htmlspecialchars($user['name']);
                                        $userStmt->close();
                                    ?></td>
                                    <td><?php echo htmlspecialchars($row['submitted_at']); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </table>
                    <?php else: ?>
                        <p>No projects submitted yet.</p>
                    <?php endif; ?>
                </div>

                <!-- Booking e-Ticket Form -->
                <div class="form-group">
                    <h4>Book an e-Ticket for Review</h4>
                    <form method="POST" action="">
                        <label for="project_id">Select Project:</label>
                        <select name="project_id" required>
                            <?php
                            $projStmt = $conn->prepare("SELECT id, project_name FROM projects");
                            $projStmt->execute();
                            $projResult = $projStmt->get_result();
                            while ($proj = $projResult->fetch_assoc()) {
                                echo "<option value='" . htmlspecialchars($proj['id']) . "'>" . htmlspecialchars($proj['project_name']) . "</option>";
                            }
                            $projStmt->close();
                            ?>
                        </select>
                        <label for="ticket_type">Ticket Type:</label>
                        <select name="ticket_type" required>
                            <option value="Review">Review Booking</option>
                        </select>
                        <label for="ticket_subject">Subject:</label>
                        <input type="text" id="ticket_subject" name="ticket_subject" required>
                        <label for="ticket_description">Description:</label>
                        <textarea id="ticket_description" name="ticket_description" rows="4" required></textarea>
                        <button type="submit" name="submit_ticket">Book e-Ticket</button>
                    </form>
                </div>

                <!-- View e-Tickets -->
                <div class="form-group">
                    <h4>Your Review e-Tickets</h4>
                    <?php if (mysqli_num_rows($ticketResult) > 0): ?>
                        <table class="tickets-table">
                            <tr>
                                <th>Type</th>
                                <th>Subject</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Created At</th>
                            </tr>
                            <?php while ($row = mysqli_fetch_assoc($ticketResult)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['ticket_type']); ?></td>
                                    <td><?php echo htmlspecialchars($row['ticket_subject']); ?></td>
                                    <td><?php echo htmlspecialchars($row['ticket_description']); ?></td>
                                    <td><?php echo htmlspecialchars($row['status']); ?></td>
                                    <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </table>
                    <?php else: ?>
                        <p>No review e-tickets booked yet.</p>
                    <?php endif; ?>
                </div>

                <!-- My Profile -->
                <div class="profile">
                    <h4>My Profile</h4>
                    <p><strong>Name:</strong> <?php echo htmlspecialchars($_SESSION['user']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
                    <p><strong>Role:</strong> <?php echo htmlspecialchars($_SESSION['role']); ?></p>
                </div>
            <?php elseif ($_SESSION['role'] === 'admin'): ?>
                <h3>Admin Panel</h3>
                <p>Here you can manage all projects, e-ticket bookings, and apply for government oversight roles.</p>

                <!-- View All Projects -->
                <div class="form-group">
                    <h4>All Projects</h4>
                    <?php if (mysqli_num_rows($projectResult) > 0): ?>
                        <table class="projects-table">
                            <tr>
                                <th>Project Name</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Submitted By</th>
                                <th>Submitted At</th>
                            </tr>
                            <?php while ($row = mysqli_fetch_assoc($projectResult)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['project_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['description']); ?></td>
                                    <td><?php echo htmlspecialchars($row['status']); ?></td>
                                    <td><?php
                                        $userStmt = $conn->prepare("SELECT name FROM users WHERE email = ?");
                                        $userStmt->bind_param("s", $row['user_email']);
                                        $userStmt->execute();
                                        $userResult = $userStmt->get_result();
                                        $user = $userResult->fetch_assoc();
                                        echo htmlspecialchars($user['name']);
                                        $userStmt->close();
                                    ?></td>
                                    <td><?php echo htmlspecialchars($row['submitted_at']); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </table>
                    <?php else: ?>
                        <p>No projects submitted yet.</p>
                    <?php endif; ?>
                </div>

                <!-- View All e-Tickets -->
                <div class="form-group">
                    <h4>All e-Ticket Bookings</h4>
                    <?php if (mysqli_num_rows($ticketResult) > 0): ?>
                        <table class="tickets-table">
                            <tr>
                                <th>Type</th>
                                <th>Subject</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Created By</th>
                                <th>Created At</th>
                            </tr>
                            <?php while ($row = mysqli_fetch_assoc($ticketResult)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['ticket_type']); ?></td>
                                    <td><?php echo htmlspecialchars($row['ticket_subject']); ?></td>
                                    <td><?php echo htmlspecialchars($row['ticket_description']); ?></td>
                                    <td><?php echo htmlspecialchars($row['status']); ?></td>
                                    <td><?php
                                        $userStmt = $conn->prepare("SELECT name FROM users WHERE email = ?");
                                        $userStmt->bind_param("s", $row['user_email']);
                                        $userStmt->execute();
                                        $userResult = $userStmt->get_result();
                                        $user = $userResult->fetch_assoc();
                                        echo htmlspecialchars($user['name']);
                                        $userStmt->close();
                                    ?></td>
                                    <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </table>
                    <?php else: ?>
                        <p>No e-tickets booked yet.</p>
                    <?php endif; ?>
                </div>

                <!-- Create e-Ticket Form -->
                <div class="form-group">
                    <h4>Create Event e-Ticket</h4>
                    <form method="POST" action="">
                        <label for="date_time">Date & Time:</label>
                        <input type="datetime-local" id="date_time" name="date_time" required>
                        <label for="program_name">Program Name:</label>
                        <input type="text" id="program_name" name="program_name" required>
                        <label for="location">Location:</label>
                        <input type="text" id="location" name="location" required>
                        <label for="program_description">Program Description:</label>
                        <textarea id="program_description" name="program_description" rows="4" required></textarea>
                        <label for="ticket_price">Ticket Price (BDT):</label>
                        <input type="number" id="ticket_price" name="ticket_price" step="0.01" min="0" required>
                        <label for="coupon_code">Coupon Code (Optional):</label>
                        <input type="text" id="coupon_code" name="coupon_code">
                        <button type="submit" name="create_event_ticket">Create e-Ticket</button>
                    </form>
                </div>

                <!-- Apply for Government Role -->
                <div class="form-group">
                    <h4>Apply for Government Oversight Role</h4>
                    <form method="POST" action="">
                        <input type="hidden" name="application_type" value="government">
                        <label for="description">Why are you suitable? (Max 500 characters)</label>
                        <textarea id="description" name="description" rows="4" maxlength="500" required></textarea>
                        <button type="submit" name="apply">Submit Application</button>
                    </form>
                </div>

                <!-- View Applications -->
                <div class="form-group">
                    <h4>Your Applications</h4>
                    <?php
                    $appStmt = $conn->prepare("SELECT application_type, description, status, submitted_at FROM applications WHERE user_email = ? ORDER BY submitted_at DESC");
                    $appStmt->bind_param("s", $user_email);
                    $appStmt->execute();
                    $appResult = $appStmt->get_result();
                    if (mysqli_num_rows($appResult) > 0): ?>
                        <table class="applications-table">
                            <tr>
                                <th>Type</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Submitted At</th>
                            </tr>
                            <?php while ($row = $appResult->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['application_type']); ?></td>
                                    <td><?php echo htmlspecialchars($row['description']); ?></td>
                                    <td><?php echo htmlspecialchars($row['status']); ?></td>
                                    <td><?php echo htmlspecialchars($row['submitted_at']); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </table>
                    <?php else: ?>
                        <p>No applications submitted yet.</p>
                    <?php endif;
                    $appStmt->close(); ?>
                </div>

                <!-- Contact Info -->
                <div class="form-group">
                    <h4>If Any Problem, Contact Us</h4>
                    <p><strong>Email:</strong> support@innovabridge.com</p>
                    <p><strong>Phone:</strong> +8801234567890</p>
                    <p><strong>Address:</strong> 123 Innovation Road, Dhaka</p>
                </div>

                <!-- My Profile -->
                <div class="profile">
                    <h4>My Profile</h4>
                    <p><strong>Name:</strong> <?php echo htmlspecialchars($_SESSION['user']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
                    <p><strong>Role:</strong> <?php echo htmlspecialchars($_SESSION['role']); ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <?php
    $conn->close();
    ?>
</body>
</html>