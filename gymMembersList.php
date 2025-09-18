<?php
include 'db_connect.php';

$sql = "SELECT id, name, email FROM gym_members ORDER BY name ASC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>FitLife Gym Members</h2>";
    echo "<ol>"; // ordered list for numbering
    while ($row = $result->fetch_assoc()) {
        echo "<li>" . htmlspecialchars($row['name']) . " (" . htmlspecialchars($row['email']) . ")</li>";
    }
    echo "</ol>";
} else {
    echo "No members found.";
}

$conn->close();
?>
