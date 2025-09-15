<?php
$servername = "localhost";
$username = "root";
$password = ""; // Use "" if no password, otherwise replace with the actual password
$dbname = "fitness_signup";

// Create connection
//$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // Get form data
  $name = $_POST['name'];
  $email = $_POST['email'];
  $password = $_POST['password'];
  //$confirm_password = $_POST['confirm_password'];

  // Validate form data
  // if ($password != $confirm_password) {
  //   echo "Passwords do not match.";
  //   exit();
  // }

  // Check if email already exists
  $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $stmt->store_result();

  if ($stmt->num_rows > 0) {
    echo "Email is already registered.";
    exit();
  }

  // Hash the password
  $hashed_password = password_hash($password, PASSWORD_BCRYPT);

  // Prepare and bind
  $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
  $stmt->bind_param("sss", $name, $email, $hashed_password);

  // Execute and check if successful
  if ($stmt->execute()) {
    echo "Registration successful";
    // Redirect to login page or another page
    header("Location: login.html");
    exit();
  } else {
    echo "Error: " . $stmt->error;
  }

  $stmt->close();
}

$conn->close();
?>
