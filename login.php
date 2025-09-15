<?php
$servername = "localhost";
$username = "root";
$password = ""; // Update this if your MySQL has a password
$dbname = "fitness_signup";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // Get form data
  $email = $_POST['email'];
  $password = $_POST['password'];

  // Prepare and bind
  $stmt = $conn->prepare("SELECT password FROM users WHERE email = ?");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $stmt->store_result();
  $stmt->bind_result($hashed_password);
  $stmt->fetch();

  if ($stmt->num_rows > 0) {
    // Verify password
    if (password_verify($password, $hashed_password)) {
      echo "Login successful";
      // Start session and redirect to a logged-in page
      session_start();
      $_SESSION['email'] = $email;
      header("Location: index.html"); // Redirect to a welcome page or dashboard
      exit();
    } else {
      echo "Invalid email or password";
    }
  } else {
    echo "No account found with this email";
  }

  $stmt->close();
}

$conn->close();
?>
