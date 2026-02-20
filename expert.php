<?php
// Database Connection
$conn = new mysqli("localhost", "root", "", "adi");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $subject = htmlspecialchars($_POST["subject"]);
    $message = htmlspecialchars($_POST["message"]);

    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $subject, $message);

    if ($stmt->execute()) {
        $success = "Message sent successfully!";
    } else {
        $error = "Something went wrong!";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Us - InnovaBridge</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f3f4f6;
      margin: 0;
      padding: 0;
    }

    .container {
      width: 90%;
      max-width: 900px;
      margin: 2rem auto;
      background: #fff;
      padding: 2rem;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    h1 {
      text-align: center;
      color: #1e293b;
    }

    .info-box {
      background-color: #e0f2fe;
      padding: 1rem;
      margin-top: 2rem;
      border-left: 4px solid #3b82f6;
    }

    .info-box h3 {
      margin-bottom: 0.5rem;
    }

    form {
      margin-top: 2rem;
    }

    input, textarea {
      width: 100%;
      padding: 0.8rem;
      margin: 0.5rem 0;
      border-radius: 5px;
      border: 1px solid #ccc;
      font-size: 1rem;
    }

    button {
      background-color: #3b82f6;
      color: white;
      padding: 0.8rem 1.5rem;
      border: none;
      font-size: 1rem;
      border-radius: 5px;
      cursor: pointer;
    }

    button:hover {
      background-color: #2563eb;
    }

    .message {
      margin: 1rem 0;
      padding: 1rem;
      border-radius: 5px;
    }

    .success {
      background-color: #d1fae5;
      color: #065f46;
      border-left: 5px solid #10b981;
    }

    .error {
      background-color: #fee2e2;
      color: #991b1b;
      border-left: 5px solid #ef4444;
    }

    .nav-buttons {
      text-align: center;
      margin-top: 2rem;
    }

    .nav-buttons a {
      display: inline-block;
      margin: 0.5rem;
      padding: 0.7rem 1.5rem;
      background-color: #1e293b;
      color: white;
      text-decoration: none;
      border-radius: 5px;
      font-weight: bold;
    }

    .nav-buttons a:hover {
      background-color: #334155;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Contact InnovaBridge Team</h1>

    <?php if (isset($success)): ?>
      <div class="message success"><?php echo $success; ?></div>
    <?php elseif (isset($error)): ?>
      <div class="message error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <input type="text" name="name" placeholder="Your Name" required />
      <input type="email" name="email" placeholder="Your Email" required />
      <input type="text" name="subject" placeholder="Subject (Optional)" />
      <textarea name="message" rows="5" placeholder="Write your message..." required></textarea>
      <button type="submit">Send Message</button>
    </form>

    <div class="nav-buttons">
      <a href="index.php">← Back to Home</a>
      <a href="features.php">🚀 View Features</a>
    </div>

    <div class="info-box">
      <h3>📍 Address</h3>
      <p>123 Innovation Road, Dhaka, Bangladesh</p>

      <h3>👨‍💼 CEO: Tapos Chandra Sarker</h3>
      <p>Email: tapos@innovabridge.com<br>Phone: +880 1760-XXXXXX</p>

      <h3>🧑‍💼 MD: Arpan Podder</h3>
      <p>Email: arpan@innovabridge.com<br>Phone: +880 1900-XXXXXX</p>
    </div>
  </div>
</body>
</html>
