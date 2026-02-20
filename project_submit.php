<?php
session_start();

$host = "localhost";
$user = "root";
$password = "";
$dbname = "adi";

$conn = mysqli_connect($host, $user, $password, $dbname);
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Ensure user is logged in
if (!isset($_SESSION['user_email'])) {
    echo "<script>alert('Please log in to submit a project.'); window.location.href = 'index.php';</script>";
    exit();
}

// Get user_id from users table based on session email
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $_SESSION['user_email']);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $user_id = $row['id'];
} else {
    echo "<script>alert('User not found. Please register or log in again.'); window.location.href = 'index.php';</script>";
    exit();
}
$stmt->close();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $category = $_POST['category'];
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $youtube = $_POST['youtube'] ?? null;
    $drive = $_POST['drive'] ?? null;
    $github = $_POST['github'] ?? null;
    $pdf = $_POST['pdf'] ?? null;

    // Validate inputs
    if (!in_array($category, ['Hardware', 'Software', 'Paper'])) {
        echo "<script>alert('Invalid category selected.');</script>";
    } else {
        $image_path = null;
        if (!empty($_FILES['image']['name'])) {
            $allowed = ['jpg', 'jpeg', 'png'];
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            if (!in_array(strtolower($ext), $allowed) || $_FILES['image']['size'] > 2000000) {
                echo "<script>alert('Invalid file type or size (max 2MB, jpg/jpeg/png only).');</script>";
            } else {
                $target_dir = "Uploads/";
                if (!is_dir($target_dir)) {
                    mkdir($target_dir, 0777, true);
                }
                $image_path = $target_dir . time() . '_' . basename($_FILES["image"]["name"]);
                if (!move_uploaded_file($_FILES["image"]["tmp_name"], $image_path)) {
                    echo "<script>alert('Failed to upload image.');</script>";
                    $image_path = null;
                }
            }
        }

        // Validate URLs
        $url_fields = ['youtube' => $youtube, 'drive' => $drive, 'github' => $github, 'pdf' => $pdf];
        foreach ($url_fields as $field => $value) {
            if ($value && !filter_var($value, FILTER_VALIDATE_URL)) {
                echo "<script>alert('Invalid $field URL.');</script>";
                $stmt->close();
                exit();
            }
        }

        $stmt = $conn->prepare("INSERT INTO projects (user_id, category, title, description, image_path, youtube_link, drive_link, github_link, pdf_link) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issssssss", $user_id, $category, $title, $desc, $image_path, $youtube, $drive, $github, $pdf);
        if ($stmt->execute()) {
            echo "<script>alert('Project submitted successfully'); window.location.href = 'view_projects.php';</script>";
        } else {
            echo "<script>alert('Submission failed: " . $stmt->error . "');</script>";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Submit Project</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background: #f0f4f8;
        }
        form {
            background: white;
            padding: 20px;
            max-width: 600px;
            margin: auto;
            border-radius: 8px;
            box-shadow: 0 0 10px #ccc;
        }
        label {
            display: block;
            margin-top: 10px;
            color: #334155;
        }
        input, textarea, select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
        }
        textarea {
            resize: vertical;
        }
        button, .back-btn {
            margin-top: 15px;
            padding: 10px 20px;
            background: #1e293b;
            color: white;
            border: none;
            border-radius: 4px;
            text-decoration: none;
            display: inline-block;
            cursor: pointer;
        }
        button:hover, .back-btn:hover {
            background: #334155;
        }
        .dynamic-fields {
            margin-top: 15px;
        }
        .center {
            text-align: center;
            margin-top: 20px;
        }
        h2 {
            text-align: center;
            color: #1e293b;
            margin-bottom: 20px;
        }
    </style>
    <script>
        function showFields() {
            const cat = document.getElementById("category").value;
            document.querySelectorAll('.field').forEach(f => f.style.display = 'none');
            if (cat === "Hardware") {
                document.getElementById("hardwareFields").style.display = "block";
            } else if (cat === "Software") {
                document.getElementById("softwareFields").style.display = "block";
            } else ifvilág

System: if (cat === "Paper") {
                document.getElementById("paperFields").style.display = "block";
            }
        }
    </script>
</head>
<body>
    <h2>Project Submission</h2>
    <form method="POST" enctype="multipart/form-data">
        <label for="category">Category:</label>
        <select name="category" id="category" onchange="showFields()" required>
            <option value="">Select</option>
            <option value="Hardware">Hardware</option>
            <option value="Software">Software</option>
            <option value="Paper">Paper</option>
        </select>

        <label for="title">Project Title:</label>
        <input type="text" name="title" id="title" required>

        <label for="description">Description:</label>
        <textarea name="description" id="description" rows="4" required></textarea>

        <label for="image">Project Image:</label>
        <input type="file" name="image" id="image" accept="image/*">

        <!-- Dynamic Fields -->
        <div class="dynamic-fields">
            <div id="hardwareFields" class="field" style="display:none;">
                <label for="youtube">YouTube Link:</label>
                <input type="url" name="youtube" id="youtube">
                <label for="drive">Google Drive Link:</label>
                <input type="url" name="drive" id="drive">
            </div>

            <div id="softwareFields" class="field" style="display:none;">
                <label for="github">GitHub Link:</label>
                <input type="url" name="github" id="github">
                <label for="drive">Google Drive Link:</label>
                <input type="url" name="drive" id="drive">
            </div>

            <div id="paperFields" class="field" style="display:none;">
                <label for="pdf">PDF Drive Link:</label>
                <input type="url" name="pdf" id="pdf">
            </div>
        </div>

        <button type="submit">Submit Project</button>
    </form>

    <div class="center">
        <a href="index.php" class="back-btn">← Back to Home</a>
    </div>
</body>
</html>