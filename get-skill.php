<?php
include "db.php";

$result = $conn->query("
SELECT skills.skill_name, users.name 
FROM skills 
JOIN users ON skills.user_id = users.id
");

while ($row = $result->fetch_assoc()) {
    echo "<p>" . $row['name'] . " teaches " . $row['skill_name'] . "</p>";
}
?>