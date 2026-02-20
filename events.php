<?php
// Connect to your database
$conn = new mysqli("localhost", "root", "", "adi");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>InnovaBridge Events</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f3f4f6;
      margin: 0;
      padding: 0;
    }
    .container {
      width: 95%;
      max-width: 1000px;
      margin: 2rem auto;
      padding: 2rem;
      background: white;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    h1 {
      text-align: center;
      color: #1e293b;
    }
    h2 {
      margin-top: 2rem;
      color: #2563eb;
    }
    .event {
      margin: 1.5rem 0;
      padding: 1rem;
      border-left: 4px solid #3b82f6;
      background: #f0f9ff;
    }
    .event p {
      margin: 0.3rem 0;
    }
    .eticket-btn, .nav-btn {
      margin-top: 1rem;
      display: inline-block;
      padding: 0.6rem 1.2rem;
      background-color: #2563eb;
      color: white;
      text-decoration: none;
      border-radius: 5px;
      font-weight: bold;
    }
    .eticket-btn:hover, .nav-btn:hover {
      background-color: #1e40af;
    }
    .top-nav {
      text-align: right;
      margin-bottom: 1rem;
    }
    .industry-list {
      color: #0f172a;
      font-style: italic;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="top-nav">
      <a href="index.php" class="nav-btn">🏠 Go to Home</a>
      <a href="features.php" class="nav-btn">🔧 Features</a>
    </div>
    <h1>InnovaBridge - Events</h1>

    <!-- Running Events -->
    <h2>🚀 Running Events</h2>

    <div class="event">
      <h3>UIU National Project Show 2025</h3>
      <p><strong>Date:</strong> June 28, 2025</p>
      <p><strong>Submission Deadline:</strong> June 25, 2025</p>
      <p><strong>Venue:</strong> UIU Campus, Dhaka</p>
      <p><strong>Hosted by:</strong> UIU APP Forum, UIU Robotics Club</p>
      <p><strong>Participating Industries:</strong> <span class="industry-list">Brain Station 23, BJIT, Walton, Robi Axiata</span></p>
      <a href="eticket.php" class="eticket-btn">🎟️ Buy E-Ticket</a>
    </div>

    <div class="event">
      <h3>Innovation Carnival - Khulna</h3>
      <p><strong>Date:</strong> June 30, 2025</p>
      <p><strong>Submission Deadline:</strong> June 27, 2025</p>
      <p><strong>Venue:</strong> Khulna Modern Science School</p>
      <p><strong>Hosted by:</strong> UIU APP Forum</p>
      <p><strong>Participating Industries:</strong> <span class="industry-list">Banglalink, ACI, Grameenphone, BASIS</span></p>
      <a href="eticket.php" class="eticket-btn">🎟️ Buy E-Ticket</a>
    </div>

    <!-- Upcoming Events -->
    <h2>📅 Upcoming Events</h2>

    <div class="event">
      <h3>Rajshahi Innovation Day</h3>
      <p><strong>Date:</strong> July 10, 2025</p>
      <p><strong>Submission Deadline:</strong> July 5, 2025</p>
      <p><strong>Venue:</strong> Rajshahi Polytechnic Institute</p>
      <p><strong>Hosted by:</strong> UIU Robotics Club</p>
      <p><strong>Industries Expected:</strong> <span class="industry-list">TechnoNext, BRAC IT, Pathao, Amber IT</span></p>
      <a href="eticket.php" class="eticket-btn">🎟️ Buy E-Ticket</a>
    </div>

    <div class="event">
      <h3>Comilla FutureTech Fest</h3>
      <p><strong>Date:</strong> July 18, 2025</p>
      <p><strong>Submission Deadline:</strong> July 14, 2025</p>
      <p><strong>Venue:</strong> Cumilla Modern High School</p>
      <p><strong>Hosted by:</strong> UIU APP Forum</p>
      <p><strong>Industries Expected:</strong> <span class="industry-list">Infolytx, BongoBD, Datasoft, bKash</span></p>
      <a href="eticket.php" class="eticket-btn">🎟️ Buy E-Ticket</a>
    </div>
  </div>
</body>
</html>
