<?php

session_start();

$conn = new mysqli("localhost", "root", "Mohamed_2006", "skill_platform");

if ($conn->connect_error) {
    die("Connection failed");
}

$id = $_GET['id'];

$sql = "DELETE FROM skills WHERE skill_id='$id'";

if ($conn->query($sql) === TRUE) {

    header("Location: profile.php");

} else {

    echo "Error";

}

?>