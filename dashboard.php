<?php
session_start();
include 'db.php';
if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit();
}
$student_id = $_SESSION['student_id'];
$result = mysqli_query($conn, "SELECT * FROM complaints WHERE student_id='$student_id' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Student Dashboard</title>
<style>
body{font-family:Arial;background:#eef2f7;margin:0;padding:30px}
.box{background:white;max-width:800px;margin:auto;padding:30px;border-radius:12px;box-shadow:0 4px 20px rgba(0,0,0,0.12)}
h2{color:#1e3a5f}
.btn{background:#2563eb;color:white;padding:10px 16px;border-radius:8px;text-decoration:none;font-weight:bold}
.logout{color:#dc2626;text-decoration:none;font-weight:bold}
table{width:100%;border-collapse:collapse;margin-top:20px}
th,td{border:1px solid #ddd;padding:10px;text-align:left}
th{background:#1e3a5f;color:white}
</style>
</head>
<body>
<div class="box">
<h2>Welcome, <?php echo $_SESSION['student_name']; ?></h2>
<p><a class="btn" href="add_complaint.php">+ Add Complaint</a></p>
<h3>My Complaints</h3>
<table>
<tr><th>Title</th><th>Category</th><th>Status</th><th>Date</th></tr>
<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
<td><?php echo $row['title']; ?></td>
<td><?php echo $row['category']; ?></td>
<td><?php echo $row['status']; ?></td>
<td><?php echo $row['created_at']; ?></td>
</tr>
<?php } ?>
</table>
<br>
<a class="logout" href="logout.php">Logout</a>
</div>
</body>
</html>