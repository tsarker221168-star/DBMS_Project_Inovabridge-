<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "adi";
$conn = mysqli_connect($host, $user, $password, $dbname);

if (!$conn) {
  die("Database connection failed!");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $event_name = $_POST["event_name"];
  $event_date = $_POST["event_date"];
  $submission_deadline = $_POST["submission_deadline"];
  $venue = $_POST["venue"];
  $companies = $_POST["companies"];
  $status = $_POST["status"];

  $query = "INSERT INTO events (event_name, event_date, submission_deadline, venue, companies, status)
            VALUES ('$event_name', '$event_date', '$submission_deadline', '$venue', '$companies', '$status')";

  if (mysqli_query($conn, $query)) {
    echo "<script>alert('Event added successfully!');</script>";
  } else {
    echo "<script>alert('Error adding event.');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Add New Event</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f1f5f9;
      margin: 0;
      padding: 20px;
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
    }

    form {
      max-width: 600px;
      margin: auto;
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    input, select, textarea {
      width: 100%;
      padding: 10px;
      margin: 8px 0 16px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    button {
      background-color: #2563eb;
      color: white;
      padding: 10px 20px;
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
  <h2>Add a New Event</h2>
  <form method="POST">
    <label>Event Name:</label>
    <input type="text" name="event_name" required />

    <label>Event Date:</label>
    <input type="date" name="event_date" required />

    <label>Submission Deadline:</label>
    <input type="date" name="submission_deadline" required />

    <label>Venue:</label>
    <input type="text" name="venue" required />

    <label>Collaborating Companies (comma-separated):</label>
    <textarea name="companies" required></textarea>

    <label>Status:</label>
    <select name="status" required>
      <option value="Running">Running</option>
      <option value="Upcoming">Upcoming</option>
    </select>

    <button type="submit">Add Event</button>
  </form>
</body>
</html>
