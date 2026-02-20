<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "adi";

$conn = mysqli_connect($host, $user, $pass, $db);

if (isset($_POST['submit'])) {
  $name = $_POST['name'];
  $desc = $_POST['description'];
  $website = $_POST['website'];

  // Image upload
  $logo = "";
  if (!empty($_FILES['logo']['name'])) {
    $logo = "uploads/" . basename($_FILES['logo']['name']);
    move_uploaded_file($_FILES['logo']['tmp_name'], $logo);
  }

  $sql = "INSERT INTO companies (name, description, logo, website) 
          VALUES ('$name', '$desc', '$logo', '$website')";
  
  if (mysqli_query($conn, $sql)) {
    echo "<script>alert('Company added!');</script>";
  } else {
    echo "Error: " . mysqli_error($conn);
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Add Company</title>
</head>
<body>
  <h2>Add New Company</h2>
  <form method="POST" enctype="multipart/form-data">
    <label>Company Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Description:</label><br>
    <textarea name="description" required></textarea><br><br>

    <label>Website (optional):</label><br>
    <input type="text" name="website"><br><br>

    <label>Company Logo:</label><br>
    <input type="file" name="logo"><br><br>

    <button type="submit" name="submit">Add Company</button>
  </form>
</body>
</html>
