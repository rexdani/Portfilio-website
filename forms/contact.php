<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 1. Get data
$name    = $_POST['name'] ?? '';
$email   = $_POST['email'] ?? '';
$subject = $_POST['subject'] ?? '';
$message = $_POST['message'] ?? '';

// 2. DB config (local)
$host = 'localhost';
$db   = 'portfolio_db';  // 🔁 your database
$user = 'root';          // 🔁 your MySQL user
$pass = '';              // 🔁 your MySQL password

$conn = new mysqli($host, $user, $pass, $db);

// 3. Check DB connection
if ($conn->connect_error) {
  die('❌ Database connection failed: ' . $conn->connect_error);
}

// 4. Insert query
$sql = "INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

if ($stmt === false) {
  die('❌ Prepare failed: ' . $conn->error);
}

$stmt->bind_param("ssss", $name, $email, $subject, $message);

if ($stmt->execute()) {
  echo "✅ Your message has been submitted successfully.";
} else {
  echo "❌ Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
