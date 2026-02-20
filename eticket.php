<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "adi";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$success = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = htmlspecialchars($_POST["name"]);
  $email = htmlspecialchars($_POST["email"]);
  $event = htmlspecialchars($_POST["event"]);
  $ticket_code = strtoupper(substr(md5(time() . rand()), 0, 8));

$stmt = $conn->prepare("INSERT INTO etickets (name, email, event_name, ticket_code) VALUES (?, ?, ?, ?)");
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}
$stmt->bind_param("ssss", $name, $email, $event, $ticket_code);

  if ($stmt->execute()) {
    $success = "✅ Thank you <b>$name</b>! Your ticket code is: <b>$ticket_code</b><br>Show this code at the event entry.";
  } else {
    $success = "❌ Something went wrong!";
  }

  $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Buy E-Ticket - InnovaBridge</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f1f5f9;
      margin: 0;
      padding: 0;
    }
    .container {
      width: 90%;
      max-width: 600px;
      background: white;
      margin: 3rem auto;
      padding: 2rem;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      color: #1e293b;
    }
    form {
      margin-top: 1.5rem;
    }
    input, select {
      width: 100%;
      padding: 0.8rem;
      margin: 0.7rem 0;
      border-radius: 5px;
      border: 1px solid #ccc;
      font-size: 1rem;
    }
    button {
      background: #2563eb;
      color: white;
      padding: 0.7rem 1.5rem;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 1rem;
    }
    button:hover {
      background: #1e40af;
    }
    .success {
      background: #d1fae5;
      padding: 1rem;
      margin-top: 1rem;
      border-left: 5px solid #10b981;
      color: #065f46;
    }
    .home-btn {
      display: inline-block;
      margin-top: 1.5rem;
      text-align: center;
      background: #3b82f6;
      color: white;
      padding: 0.6rem 1.2rem;
      border-radius: 5px;
      text-decoration: none;
      font-weight: bold;
    }
    .home-btn:hover {
      background-color: #2563eb;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>🎟️ E-Ticket Registration</h2>

    <?php if ($success): ?>
      <div class="success"><?php echo $success; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <input type="text" name="name" placeholder="Your Name" required />
      <input type="email" name="email" placeholder="Your Email" required />
      <select name="event" required>
        <option value="">-- Select Event --</option>
        <option value="UIU Project Show 2025">UIU Project Show 2025</option>
        <option value="Robotics Showcase 2025">Robotics Showcase 2025</option>
        <option value="Tech Carnival 2025">Tech Carnival 2025</option>
      </select>
      <button type="submit">Get My E-Ticket</button>
    </form>

    <div style="text-align: center;">
      <a href="index.php" class="home-btn">← Back to Home</a>
    </div>
  </div>
</body>
</html>