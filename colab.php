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

$message = '';

if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $organization = mysqli_real_escape_string($conn, $_POST['organization']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $msg = mysqli_real_escape_string($conn, $_POST['message']);
    $project_interest = mysqli_real_escape_string($conn, $_POST['project_interest']);

    // Simple validation
    if (!$name || !$email || !$organization || !$msg) {
        $message = "Please fill in all required fields.";
    } else {
        $insert = "INSERT INTO collaboration_requests 
                   (name, email, organization, phone, message, project_interest) 
                   VALUES 
                   ('$name', '$email', '$organization', '$phone', '$msg', '$project_interest')";
        if (mysqli_query($conn, $insert)) {
            $message = "Thank you! Your request has been submitted successfully.";
        } else {
            $message = "Error: Could not submit your request. Please try again.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Request for Collaboration - InnovaBridge</title>
<style>
  body { font-family: Arial, sans-serif; background: #f9fafb; color: #1e293b; padding: 20px; }
  .container { max-width: 600px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px #ccc; }
  h2 { text-align: center; margin-bottom: 1.5rem; }
  label { display: block; margin: 0.8rem 0 0.3rem; }
  input[type=text], input[type=email], textarea {
    width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;
  }
  textarea { resize: vertical; height: 100px; }
  button {
    margin-top: 1.5rem; background-color: #2563eb; color: white; border: none;
    padding: 12px 20px; font-size: 1rem; border-radius: 5px; cursor: pointer;
  }
  button:hover { background-color: #1e40af; }
  .message { margin: 1rem 0; padding: 10px; background-color: #e0f2fe; border-radius: 5px; color: #0369a1; }
  a.back { display: block; margin-top: 20px; text-align: center; color: #2563eb; text-decoration: none; }
  a.back:hover { text-decoration: underline; }
</style>
</head>
<body>

<div class="container">
  <h2>Request for Collaboration</h2>

  <?php if($message): ?>
    <div class="message"><?= htmlspecialchars($message) ?></div>
  <?php endif; ?>

  <form method="POST" action="">
    <label for="name">Your Name <sup style="color:red">*</sup></label>
    <input type="text" id="name" name="name" required />

    <label for="email">Email <sup style="color:red">*</sup></label>
    <input type="email" id="email" name="email" required />

    <label for="organization">Organization Name <sup style="color:red">*</sup></label>
    <input type="text" id="organization" name="organization" required />

    <label for="phone">Phone Number</label>
    <input type="text" id="phone" name="phone" />

    <label for="project_interest">Project of Interest (Optional)</label>
    <input type="text" id="project_interest" name="project_interest" />

    <label for="message">Message / Details <sup style="color:red">*</sup></label>
    <textarea id="message" name="message" required></textarea>

    <button type="submit" name="submit">Submit Request</button>
  </form>

  <a href="features.php" class="back">← Back to Features</a>
</div>

</body>
</html>
