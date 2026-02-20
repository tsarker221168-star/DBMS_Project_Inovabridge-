<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
  echo "<script>alert('Access denied! Admins only.'); window.location.href = 'index.php';</script>";
  exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Vote Results</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      padding: 2rem;
      background: #f1f5f9;
    }
    h1 {
      color: #1e293b;
      text-align: center;
    }
    .chart-box {
      margin: 2rem auto;
      width: 80%;
      height: 400px;
      background: white;
      border: 1px solid #ccc;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      padding: 2rem;
      text-align: center;
    }
  </style>
</head>
<body>
  <h1>Live Vote Results</h1>
  <div class="chart-box">
    <!-- This is a placeholder chart -->
    <p>[Chart will show vote percentages here]</p>
  </div>
</body>
</html>
