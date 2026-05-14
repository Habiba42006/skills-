<?php

session_start();

$conn = new mysqli("localhost", "root", "Mohamed_2006", "skill_platform");

if ($conn->connect_error) {
    die("Connection failed");
}

$name = $_SESSION['user'];

$full_name = $_POST['full_name'];
$email = $_POST['email'];
$bio = $_POST['bio'];
$phone = $_POST['phone'];

$sql = "UPDATE users SET

full_name='$full_name',
email='$email',
bio='$bio',
phone='$phone'

WHERE full_name='$name'";

if ($conn->query($sql) === TRUE) {

    $_SESSION['user'] = $full_name;

    header("Location: profile.php");

} else {

    echo "Error";

}

?>