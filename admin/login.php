<?php
session_start();
if(isset($_SESSION['admin'])){
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login - Bhagyashree India Associate</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        background: url('../images/mud-bg.jpg') no-repeat center center/cover;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        position: relative;
    }
    body::before {
        content: "";
        position: absolute;
        inset: 0;
        background-color: rgba(0,0,0,0.4);
        backdrop-filter: blur(5px);
        z-index: 0;
    }
    .login-box {
        position: relative;
        z-index: 1;
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 30px;
        width: 350px;
        text-align: center;
        box-shadow: 0 0 15px rgba(0,0,0,0.3);
    }
    .login-box img {
        width: 100px;
        margin-bottom: 15px;
    }
    .form-control {
        background: rgba(255,255,255,0.8);
    }
    h3 {
        color: #fff;
        margin-bottom: 15px;
    }
    label {
        color: #fff;
        text-align: left;
        display: block;
    }
</style>
</head>
<body>
    <div class="login-box">
        <img src="../images/logo.png" alt="Company Logo">
        <h3>Admin Login</h3>
        <form method="POST" action="">
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-warning w-100">Login</button>
        </form>
    </div>
</body>
</html>
<?php
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $user=$_POST['username'];
    $pass=$_POST['password'];
    if($user=="admin" && $pass=="1234"){
        $_SESSION['admin']=$user;
        header("Location: dashboard.php");
        exit();
    } else {
        echo "<script>alert('Invalid Credentials');</script>";
    }
}
?>
