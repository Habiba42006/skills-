<?php

session_start();

$conn = new mysqli("localhost", "root", "Mohamed_2006", "skill_platform");

if ($conn->connect_error) {

    die("Connection failed: " . $conn->connect_error);

}

$name = $_SESSION['user'];

$getUser = "SELECT * FROM users WHERE full_name='$name'";

$userResult = $conn->query($getUser);

$user = $userResult->fetch_assoc();

$userId = $user['user_id'];

$title = $_POST['skillTitle'];
$category = $_POST['skillCategory'];
$level = $_POST['skillLevel'];
$description = $_POST['skillDesc'];
$returnSkill = $_POST['skillReturn'];

$imageName = "";

if (isset($_FILES['imageUpload']) && $_FILES['imageUpload']['error'] == 0) {

    $imageName = time() . "_" . $_FILES['imageUpload']['name'];

    move_uploaded_file(
        $_FILES['imageUpload']['tmp_name'],
        "uploads/" . $imageName
    );
}

$sql = "INSERT INTO skills

(user_id, category_id, skill_title, skill_description, skill_level)

VALUES

('$userId', '$category', '$title', '$description', '$level')";

if ($conn->query($sql) === TRUE) {

    echo "
<script>

    alert('🎉 Skill posted successfully!');

    window.location.href='profile.php';

</script>
";

} else {

    echo "Error: " . $conn->error;

}

$conn->close();

?>