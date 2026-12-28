<!DOCTYPE html>
<html>
<head>
<title>Hostel and Mess Complaint System</title>
<style>
body{font-family:Arial;background:#eef2f7;display:flex;justify-content:center;align-items:center;height:100vh;margin:0}
.box{background:white;padding:35px;width:340px;border-radius:12px;box-shadow:0 4px 20px rgba(0,0,0,0.15);text-align:center}
h2{color:#1e3a5f;margin-bottom:5px}
p{color:#666;font-size:14px}
input{width:100%;padding:12px;margin:8px 0;border:1px solid #ccc;border-radius:8px;box-sizing:border-box}
button{width:100%;padding:12px;background:#2563eb;color:white;border:none;border-radius:8px;font-size:16px;cursor:pointer}
a{color:#2563eb;text-decoration:none;font-size:14px}
</style>
</head>
<body>
<div class="box">
<h2>Hostel & Mess</h2>
<p>Complaint Management System</p>
<form method="post" action="login_process.php">
<input type="email" name="email" placeholder="Enter Email" required>
<input type="password" name="password" placeholder="Enter Password" required>
<button type="submit">Login</button>
</form>
<p>New student? <a href="register.php">Register here</a></p>
</div>
</body>
</html>