<?php
// Connect to MySQL
$conn = new mysqli("localhost", "root", "", "bhagyashree");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data and trim
$name = trim($_POST['name']);
$email = trim($_POST['email']);
$phone = trim($_POST['phone']);
$message = trim($_POST['message']);

// Basic validation
if(empty($name) || empty($email) || empty($phone) || empty($message)) {
    echo "<script>alert('Please fill all fields.'); window.history.back();</script>";
    exit();
}

// Prepare statement to prevent SQL injection
$stmt = $conn->prepare("INSERT INTO contact_messages (name, email, phone, message) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $email, $phone, $message);

if($stmt->execute()) {
    echo "<script>alert('Message submitted successfully!'); window.location='contact.html';</script>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
