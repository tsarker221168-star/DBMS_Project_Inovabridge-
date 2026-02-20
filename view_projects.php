<?php
session_start();

// Allow only Admin
if (!isset($_SESSION['user']) || $_SESSION['user'] !== 'admin') {
    echo "<h2 style='text-align:center; color:red;'>Access Denied: Only Admins Can View This Page.</h2>";
    exit;
}

// DB Connection
$host = "localhost";
$user = "root";
$password = "";
$dbname = "adi";

$conn = mysqli_connect($host, $user, $password, $dbname);
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Fetch Projects
$sql = "SELECT * FROM projects ORDER BY submitted_at DESC";
$result = mysqli_query($conn, $sql);
if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Submitted Projects - Admin View</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f4;
      padding: 20px;
    }
    h1 {
      text-align: center;
      color: #1e293b;
      margin-bottom: 30px;
    }
    .project {
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      margin: 20px auto;
      padding: 20px;
      max-width: 900px;
    }
    .project img {
      max-width: 100%;
      height: auto;
      border-radius: 5px;
      margin-bottom: 10px;
    }
    .project h2 {
      margin: 10px 0;
      color: #2563eb;
    }
    .project p {
      color: #333;
      margin-bottom: 10px;
    }
    .links a {
      margin-right: 12px;
      display: inline-block;
      color: #1e40af;
      text-decoration: none;
      font-weight: bold;
    }
    .links a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<h1>Submitted Projects (Admin Panel)</h1>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
  <div class="project">
    <?php if ($row['image_path']) { ?>
      <img src="<?php echo htmlspecialchars($row['image_path']); ?>" alt="Project Image">
    <?php } ?>
    
    <h2><?php echo htmlspecialchars($row['title']); ?></h2>
    <p><strong>Category:</strong> <?php echo htmlspecialchars($row['category']); ?></p>
    <p><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>

    <div class="links">
      <?php if (!empty($row['youtube_link'])) { ?>
        <a href="<?php echo htmlspecialchars($row['youtube_link']); ?>" target="_blank">YouTube</a>
      <?php } ?>
      <?php if (!empty($row['drive_link'])) { ?>
        <a href="<?php echo htmlspecialchars($row['drive_link']); ?>" target="_blank">Drive</a>
      <?php } ?>
      <?php if (!empty($row['github_link'])) { ?>
        <a href="<?php echo htmlspecialchars($row['github_link']); ?>" target="_blank">GitHub</a>
      <?php } ?>
      <?php if (!empty($row['pdf_link'])) { ?>
        <a href="<?php echo htmlspecialchars($row['pdf_link']); ?>" target="_blank">PDF</a>
      <?php } ?>
    </div>
  </div>
<?php } ?>

</body>
</html>
