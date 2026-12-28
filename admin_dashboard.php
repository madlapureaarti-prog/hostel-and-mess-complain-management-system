<?php
session_start();
include 'db.php';
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $status = $_POST['status'];
    mysqli_query($conn, "UPDATE complaints SET status='$status' WHERE id='$id'");
}
$matoshri = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM complaints WHERE building='Matoshri'"))['total'];
$godavari = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM complaints WHERE building='Godavari'"))['total'];
$siddheshwar = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM complaints WHERE building='Siddheshwar'"))['total'];

if (isset($_GET['building'])) {
    $building = $_GET['building'];
    $result = mysqli_query($conn, "SELECT complaints.*, students.name FROM complaints JOIN students ON complaints.student_id = students.id WHERE complaints.building='$building' ORDER BY complaints.id DESC");
} else {
    $result = mysqli_query($conn, "SELECT complaints.*, students.name FROM complaints JOIN students ON complaints.student_id = students.id ORDER BY complaints.id DESC");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<style>
body{font-family:Arial;background:#eef2f7;padding:30px}
.box{background:white;max-width:1100px;margin:auto;padding:30px;border-radius:12px;box-shadow:0 4px 20px rgba(0,0,0,0.12)}
.panels{display:flex;gap:16px;margin:20px 0}
.panel{flex:1;padding:22px;border-radius:12px;color:white;text-decoration:none;text-align:center}
.panel h3{margin:0;font-size:22px}
.panel p{margin:8px 0 0;font-size:18px}
.m{background:#2563eb}.g{background:#059669}.s{background:#7c3aed}
table{width:100%;border-collapse:collapse;margin-top:20px}
th,td{border:1px solid #ddd;padding:10px;text-align:left}
th{background:#1e3a5f;color:white}
button{background:#2563eb;color:white;border:none;padding:8px 12px;border-radius:6px;cursor:pointer}
.logout{color:#dc2626;text-decoration:none;font-weight:bold}
</style>
</head>
<body>
<div class="box">
<h2>Admin Dashboard</h2>
<div class="panels">
<a class="panel m" href="admin_dashboard.php?building=Matoshri"><h3>Matoshri</h3><p><?php echo $matoshri; ?> Complaints</p></a>
<a class="panel g" href="admin_dashboard.php?building=Godavari"><h3>Godavari</h3><p><?php echo $godavari; ?> Complaints</p></a>
<a class="panel s" href="admin_dashboard.php?building=Siddheshwar"><h3>Siddheshwar</h3><p><?php echo $siddheshwar; ?> Complaints</p></a>
</div>
<p><a href="admin_dashboard.php">Show All Complaints</a></p>
<table>
<tr><th>Student</th><th>Building</th><th>Title</th><th>Category</th><th>Description</th><th>Status</th><th>Action</th></tr>
<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['building']; ?></td>
<td><?php echo $row['title']; ?></td>
<td><?php echo $row['category']; ?></td>
<td><?php echo $row['description']; ?></td>
<td><?php echo $row['status']; ?></td>
<td>
<form method="post">
<input type="hidden" name="id" value="<?php echo $row['id']; ?>">
<select name="status">
<option>Pending</option>
<option>In Progress</option>
<option>Resolved</option>
</select>
<button type="submit" name="update">Update</button>
</form>
</td>
</tr>
<?php } ?>
</table>
<br>
<a class="logout" href="logout.php">Logout</a>
</div>
</body>
</html>