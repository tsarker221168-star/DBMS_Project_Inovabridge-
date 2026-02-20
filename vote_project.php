<?php
session_start();
$host = "localhost";
$user = "root";
$password = "";
$dbname = "adi";

$conn = mysqli_connect($host, $user, $password, $dbname);
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['vote'])) {
  $voter_email = $_POST['voter_email'];
  $voter_type = $_POST['voter_type'];
  $project_id = $_POST['project_id'];
  $vote_value = $voter_type == 'Judge' ? 2.0 : 0.5;

  $check = mysqli_query($conn, "SELECT * FROM votes WHERE voter_email = '$voter_email'");
  if (mysqli_num_rows($check) > 0) {
    echo "<script>alert('You have already voted!');</script>";
  } else {
    $insert = "INSERT INTO votes (voter_email, voter_type, project_id, vote_value)
               VALUES ('$voter_email', '$voter_type', $project_id, $vote_value)";
    if (mysqli_query($conn, $insert)) {
      echo "<script>alert('Vote submitted successfully!');</script>";
    } else {
      echo "<script>alert('Failed to vote.');</script>";
    }
  }
}

$projects = mysqli_query($conn, "SELECT * FROM projects");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Vote for Projects</title>
  <style>
    body { font-family: Arial; background-color: #f9fafb; padding: 2rem; }
    h2 { text-align: center; }
    .project-box {
      background: white;
      padding: 1rem;
      margin-bottom: 1.2rem;
      box-shadow: 0 0 5px rgba(0,0,0,0.1);
    }
    form { display: flex; flex-direction: column; gap: 0.5rem; }
    input, select, button { padding: 0.5rem; }
  </style>
</head>
<body>

<h2>Vote for a Project</h2>

<?php while($row = mysqli_fetch_assoc($projects)): ?>
  <div class="project-box">
    <h3><?= $row['title'] ?></h3>
    <p><?= $row['description'] ?></p>
    <form method="POST">
      <input type="hidden" name="project_id" value="<?= $row['id'] ?>">
      <input type="email" name="voter_email" placeholder="Your Email" required>
      <select name="voter_type" required>
        <option value="">Select Type</option>
        <option value="Student">Student</option>
        <option value="Judge">Judge</option>
      </select>
      <button type="submit" name="vote">Vote</button>
    </form>
  </div>
<?php endwhile; ?>

</body>
</html>
