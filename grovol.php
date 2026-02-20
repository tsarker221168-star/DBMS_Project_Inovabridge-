<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "adi";

$conn = mysqli_connect($host, $user, $password, $dbname);
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = mysqli_real_escape_string($conn, $_POST["name"]);
  $email = mysqli_real_escape_string($conn, $_POST["email"]);
  $role = mysqli_real_escape_string($conn, $_POST["role"]);
  $message = mysqli_real_escape_string($conn, $_POST["message"]);

  $sql = "INSERT INTO volunteer_requests (name, email, role, message) VALUES ('$name', '$email', '$role', '$message')";
  if (mysqli_query($conn, $sql)) {
    echo "<script>alert('Your $role request has been submitted successfully.');</script>";
  } else {
    echo "<script>alert('Error! Please try again later.');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Volunteer & Grooming Request</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f3f4f6;
      margin: 0;
      padding: 0;
    }

    .container {
      width: 90%;
      max-width: 600px;
      margin: 3rem auto;
      background: white;
      padding: 2rem;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      margin-bottom: 1.5rem;
      color: #1e293b;
    }

    form label {
      display: block;
      margin-top: 1rem;
      color: #334155;
    }

    form input, form textarea, form select {
      width: 100%;
      padding: 0.6rem;
      margin-top: 0.4rem;
      border-radius: 5px;
      border: 1px solid #cbd5e1;
    }

    form textarea {
      resize: vertical;
    }

    form button {
      margin-top: 1.5rem;
      padding: 0.7rem 1.5rem;
      background-color: #2563eb;
      color: white;
      border: none;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
      width: 100%;
    }

    form button:hover {
      background-color: #1e40af;
    }

    .back-link {
      text-align: center;
      margin-top: 2rem;
    }

    .back-link a {
      color: #2563eb;
      text-decoration: none;
      font-weight: bold;
    }
    .back-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Volunteer / Grooming Request Form</h2>
    <form method="POST" action="">
      <label for="name">Your Full Name</label>
      <input type="text" name="name" required>

      <label for="email">Email Address</label>
      <input type="email" name="email" required>

      <label for="role">Select Your Request Type</label>
      <select name="role" required>
        <option value="">-- Choose an Option --</option>
        <option value="Volunteer">Volunteer</option>
        <option value="Grooming">Project Grooming Session</option>
      </select>

      <label for="message">Your Message (Optional)</label>
      <textarea name="message" rows="4" placeholder="Write your message..."></textarea>

      <button type="submit">Submit Request</button>
    </form>

    <div class="back-link">
      <p><a href="features.php">← Back to Features</a></p>
    </div>
  </div>
</body>
</html>
