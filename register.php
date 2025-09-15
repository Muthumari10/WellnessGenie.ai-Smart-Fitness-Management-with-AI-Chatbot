<?php
session_start();
$servername = "localhost";
$db_username = "root";
$db_password = "";
$dbname = "project"; // Fill in your database name

$conn = new mysqli($servername, $db_username, $db_password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['email']) && isset($_POST['password'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM admin WHERE email=? AND password=?");
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $_SESSION['email'] = $email;
        header("Location: index.html");
        exit();
    } else {
        echo "Login failed. Invalid username or password.";
    }
    $stmt->close();
}
$conn->close();
?>