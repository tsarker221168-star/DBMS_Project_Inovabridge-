<?php
session_start();
if (!isset($_SESSION['judge_name'])) {
  header("Location: judge_login.php");
  exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Judge Dashboard</title>
</head>
<body>
  <h2>Welcome, <?php echo $_SESSION['judge_name']; ?>!</h2>
  <p><a href="judge_panel.php">Give Scores</a></p>
  <p><a href="logout.php">Logout</a></p>
</body>
</html>
