<?php
session_start();
include 'db.php';
if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit();
}
if (isset($_POST['submit'])) {
    $student_id = $_SESSION['student_id'];
    $building = $_POST['building'];
    $title = $_POST['title'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $sql = "INSERT INTO complaints (student_id, building, title, category, description) VALUES ('$student_id', '$building', '$title', '$category', '$description')";
    mysqli_query($conn, $sql);
    echo "<script>alert('Complaint submitted successfully'); window.location='dashboard.php';</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Add Complaint</title>
<style>
body{font-family:Arial;background:#eef2f7;padding:30px}
.box{background:white;max-width:600px;margin:auto;padding:30px;border-radius:12px;box-shadow:0 4px 20px rgba(0,0,0,0.12)}
input,select,textarea{width:100%;padding:10px;margin:8px 0 16px;border:1px solid #ccc;border-radius:8px;box-sizing:border-box}
button{background:#2563eb;color:white;border:none;padding:12px 20px;border-radius:8px;cursor:pointer}
</style>
</head>
<body>
<div class="box">
<h2>Add Complaint</h2>
<form method="post">
<label>Hostel Building</label>
<select name="building" required>
<option value="">Select Building</option>
<option>Matoshri</option>
<option>Godavari</option>
<option>Siddheshwar</option>
</select>
<label>Title</label>
<input type="text" name="title" required placeholder="e.g. Fan not working">
<label>Category</label>
<select name="category">
<option>Electricity</option>
<option>Water</option>
<option>Cleaning</option>
<option>Food</option>
<option>Other</option>
</select>
<label>Description</label>
<textarea name="description" rows="4" required></textarea>
<button type="submit" name="submit">Submit Complaint</button>
</form>
<br><a href="dashboard.php">Back to Dashboard</a>
</div>
</body>
</html>