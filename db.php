<?php

session_start();

$conn = mysqli_connect("localhost", "root", "Mohamed_2006", "skill_platform");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

?>