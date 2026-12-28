<?php
session_start();
include 'db.php';
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    if ($username == 'admin' && $password == 'admin123') {
        $_SESSION['admin'] = $username;
        header("Location: admin_dashboard.php");
    } else {
        echo "<script>alert('Wrong username or password');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<style>
body{font-family:Arial;background:#eef2f7;padding:30px}
.box{background:white;max-width:400px;margin:auto;padding:30px;border-radius:12px;box-shadow:0 4px 20px rgba(0,0,0,0.12)}
input{width:100%;padding:10px;margin:8px 0 16px;border:1px solid #ccc;border-radius:8px;box-sizing:border-box}
button{width:100%;background:#1e3a5f;color:white;border:none;padding:12px;border-radius:8px;cursor:pointer}
</style>
</head>
<body>
<div class="box">
<h2>Admin Login</h2>
<form method="post">
<label>Username</label>
<input type="text" name="username" required>
<label>Password</label>
<input type="password" name="password" required>
<button type="submit" name="login">Login</button>
</form>
</div>
</body>
</html>