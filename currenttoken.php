<?php
include 'db.php';
$current_date = date("Y-m-d");


$result = $conn->query("SELECT token_number FROM token WHERE status = 'booked' AND date = '$current_date' ORDER BY token_number ASC LIMIT 1");

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo "<h3>Current Token Being Served: " . $row['token_number'] . "</h3>";
} else {
    echo "<h3>No tokens currently being served.</h3>";
}

$conn->close();
?>
