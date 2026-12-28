<?php
session_start();
include "db.php";

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM students WHERE email = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$student = mysqli_fetch_assoc($result);

if ($student && password_verify($password, $student['password'])) {
    $_SESSION['student_id'] = $student['id'];
    $_SESSION['student_name'] = $student['name'];
    header("Location: dashboard.php");
} else {
    echo "<script>alert('Wrong email or password'); window.location='index.php';</script>";
}
?>