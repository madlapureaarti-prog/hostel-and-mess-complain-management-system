<?php
include "db.php";

$name = $_POST['name'];
$roll_no = $_POST['roll_no'];
$room_no = $_POST['room_no'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$sql = "INSERT INTO students (name, roll_no, room_no, email, password)
VALUES (?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "sssss", $name, $roll_no, $room_no, $email, $password);

if (mysqli_stmt_execute($stmt)) {
    echo "<script>alert('Register successful. Now login.'); window.location='index.php';</script>";
} else {
    echo "<script>alert('Email or Roll No already registered.'); window.location='register.php';</script>";
}
?>