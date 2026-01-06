<?php
include 'db.php';

$current_date = date("Y-m-d");

$result = $conn->query("SELECT token_number FROM token WHERE date = '$current_date' AND status = 'available'");

echo "<h3>Available Tokens for $current_date</h3>";

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "Token " . $row['token_number'] . " is available.<br>";
    }
} else {
    echo "No tokens available.";
}

$conn->close();
?>
