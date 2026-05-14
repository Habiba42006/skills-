<?php

$conn = new mysqli("localhost", "root", "", "skill_swap");

if ($conn->connect_error) {
    die("Connection failed");
}

// SAVE REQUEST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $skill_name = $_POST["skill_name"];
    $skill_description = $_POST["skill_description"];
    $category = $_POST["category"];

    $requester_name = $_POST["requester_name"];
    $swap_with = $_POST["swap_with"];
    $message = $_POST["message"];

    $sql = "INSERT INTO swap_requests
    (skill_name, skill_description, category,
    requester_name, swap_with, message)

    VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "ssssss",
        $skill_name,
        $skill_description,
        $category,
        $requester_name,
        $swap_with,
        $message
    );

    if ($stmt->execute()) {
        $success = true;
    }
}

?>