<?php
// Database connection
$conn = mysqli_connect("localhost", "root", "", "adi");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judge_name = mysqli_real_escape_string($conn, $_POST['judge_name']);
    $project_title = mysqli_real_escape_string($conn, $_POST['project_title']);
    $score = (int) $_POST['score'];
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);

    $sql = "INSERT INTO judge_scores (judge_name, project_title, score, comment)
            VALUES ('$judge_name', '$project_title', '$score', '$comment')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Score submitted successfully!');</script>";
    } else {
        echo "<script>alert('Submission failed.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Judge Panel - InnovaBridge</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f1f5f9;
      padding: 30px;
    }
    .form-box {
      background: white;
      max-width: 500px;
      margin: auto;
      padding: 2rem;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      color: #1e293b;
      margin-bottom: 1.5rem;
    }
    label {
      display: block;
      margin: 10px 0 5px;
      color: #334155;
    }
    input, textarea {
      width: 100%;
      padding: 10px;
      margin-bottom: 1rem;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    button {
      width: 100%;
      padding: 0.8rem;
      background-color: #2563eb;
      color: white;
      font-size: 1rem;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    button:hover {
      background-color: #1e40af;
    }
  </style>
</head>
<body>
  <div class="form-box">
    <h2>Judge Panel - Submit Score</h2>
    <form method="POST" action="">
      <label for="judge_name">Judge Name</label>
      <input type="text" name="judge_name" id="judge_name" required>

      <label for="project_title">Project Title</label>
      <input type="text" name="project_title" id="project_title" required>

      <label for="score">Score (0-10)</label>
      <input type="number" name="score" id="score" min="0" max="10" required>

      <label for="comment">Comment</label>
      <textarea name="comment" id="comment" rows="4"></textarea>

      <button type="submit">Submit Score</button>
    </form>
  </div>
</body>
</html>
