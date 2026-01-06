<?php
include("db.php");
session_start();

$admin_id = $_SESSION['user_id'] ?? null;


if (!$admin_id) {
    echo "not logged in. <a href='login.php'>login here</a>";
    die();
}


echo "<h1>All Booked Token Details</h1>";

$sql = "SELECT b.booking_id, p.name AS patient_name, t.token_number, t.date 
        FROM booking b 
        JOIN patient p ON b.patient_id = p.patient_id 
        JOIN token t ON b.token_id = t.token_id";

$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    echo "<table border='1'>";
    echo "<tr><th>Booking ID</th><th>Patient Name</th><th>Token Number</th><th>Date</th></tr>";

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['booking_id'] . "</td>";
        echo "<td>" . $row['patient_name'] . "</td>";
        echo "<td>" . $row['token_number'] . "</td>";
        echo "<td>" . $row['date'] . "</td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "No bookings yet.";
}

mysqli_close($conn);
?>
