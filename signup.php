<?php
include "db.php";

$name = $_POST['full_name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$password = $_POST['password'];
$gender = $_POST['gender'];

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (full_name, email, phone, password, gender)
VALUES ('$name', '$email', '$phone', '$hashed_password', '$gender')";

if (mysqli_query($conn, $sql)) {
    header("Location: login.html");
    exit();
} else {
    echo mysqli_error($conn);
}
?>