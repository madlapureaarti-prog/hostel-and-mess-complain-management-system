<!DOCTYPE html>
<html>
<head>
<title>Student Register</title>
<style>
body{font-family:Arial;background:#eef2f7;display:flex;justify-content:center;align-items:center;min-height:100vh;margin:0}
.box{background:white;padding:35px;width:360px;border-radius:12px;box-shadow:0 4px 20px rgba(0,0,0,0.15);text-align:center}
h2{color:#1e3a5f}
input{width:100%;padding:12px;margin:7px 0;border:1px solid #ccc;border-radius:8px;box-sizing:border-box}
button{width:100%;padding:12px;background:#16a34a;color:white;border:none;border-radius:8px;font-size:16px;cursor:pointer}
a{color:#2563eb;text-decoration:none;font-size:14px}
</style>
</head>
<body>
<div class="box">
<h2>Student Register</h2>
<form method="post" action="register_process.php">
<input type="text" name="name" placeholder="Full Name" required>
<input type="text" name="roll_no" placeholder="Roll Number" required>
<input type="text" name="room_no" placeholder="Room Number" required>
<input type="email" name="email" placeholder="Enter Email" required>
<input type="password" name="password" placeholder="Create Password" required>
<button type="submit">Register</button>
</form>
<p>Already registered? <a href="index.php">Login here</a></p>
</div>
</body>
</html>