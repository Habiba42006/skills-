<?php

$conn = new mysqli("localhost", "root", "Mohamed_2006", "skill_platform");

if ($conn->connect_error) {
    die("Connection failed");
}

$id = $_POST['skill_id'];

$title = $_POST['skill_title'];

$desc = $_POST['skill_description'];

$level = $_POST['skill_level'];

$sql = "UPDATE skills SET

skill_title='$title',
skill_description='$desc',
skill_level='$level'

WHERE skill_id='$id'";

if ($conn->query($sql) === TRUE) {

    header("Location: profile.php");

} else {

    echo "Error";

}

?>