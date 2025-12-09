<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}
include('../db/connection.php');

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM contact_messages WHERE id=$id");
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Message</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
    <a href="dashboard.php" class="btn btn-secondary mb-3">← Back to Dashboard</a>
    <h2>Message Details</h2>
    <table class="table table-bordered mt-3">
        <tr><th>Name</th><td><?php echo $row['name']; ?></td></tr>
        <tr><th>Email</th><td><?php echo $row['email']; ?></td></tr>
        <tr><th>Phone</th><td><?php echo $row['phone']; ?></td></tr>
        <tr><th>Message</th><td><?php echo $row['message']; ?></td></tr>
        <tr><th>Date</th><td><?php echo $row['created_at']; ?></td></tr>
    </table>
</div>
</body>
</html>
