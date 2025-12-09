<?php
// Connect to MySQL
$conn = new mysqli("localhost", "root", "", "bhagyashree");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch messages for dashboard (optional preview)
$sql = "SELECT * FROM contact_messages ORDER BY id DESC LIMIT 5";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('mudhouse.jpg') no-repeat center center fixed;
            background-size: cover;
        }
        .overlay {
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            background-color: rgba(255,255,255,0.2);
            min-height: 100vh;
            padding: 20px;
        }
        .logo {
            width: 150px;
            display: block;
            margin: 0 auto 20px auto;
        }
        .card {
            background-color: rgba(255,255,255,0.7);
        }
        a.btn-view {
            text-decoration: none;
        }
    </style>
</head>
<body>
<div class="overlay">
    <!-- Company Logo -->
    <img src="../images/logo.png" alt="Company Logo" class="logo">

    <div class="container">
        <h2 class="text-center mb-4">Admin Dashboard</h2>
        
        <!-- Quick Links -->
        <div class="mb-4 text-center">
            <a href="view_message.php" class="btn btn-danger">View All Contact Messages</a>
        </div>

        <!-- Recent Messages -->
        <h4>Recent Contact Messages</h4>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Message</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td>".htmlspecialchars($row['id'])."</td>
                                <td>".htmlspecialchars($row['name'])."</td>
                                <td>".htmlspecialchars($row['email'])."</td>
                                <td>".htmlspecialchars(substr($row['message'],0,50))."...</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='4' class='text-center'>No messages yet.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>

<?php $conn->close(); ?>
