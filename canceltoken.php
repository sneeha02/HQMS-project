<?php
include 'db.php';
session_start();

$user_id = $_SESSION['user_id'] ?? null;
$current_date = date("Y-m-d");


if (!$user_id) {
    echo "<script>alert('User not logged in.'); window.location.href='login.php';</script>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $token_to_cancel = intval($_POST['token_number']);

    
    $check = $conn->query("SELECT token_id FROM token WHERE token_number = '$token_to_cancel' AND date = '$current_date'");

    if ($check && $check->num_rows > 0) {
        $tokenDetail = $check->fetch_assoc();
        $tokenId = $tokenDetail['token_id'];

       
        $bookingCheck = $conn->query("SELECT * FROM booking WHERE patient_id = '$user_id' AND token_id = '$tokenId'");

        if ($bookingCheck && $bookingCheck->num_rows > 0) {
            
            $deleteBooking = $conn->query("DELETE FROM booking WHERE patient_id = '$user_id' AND token_id = '$tokenId'");

           
            $conn->query("UPDATE token SET status = 'available' WHERE token_id = '$tokenId'");

            echo "Token $token_to_cancel has been canceled successfully.";
        } else {
            echo "You have not booked this token.";
        }
    } else {
        echo "Invalid token number or no such token exists for today.";
    }
}

$conn->close();
?>

<!-- HTML Form -->
<form method="POST" action="canceltoken.php">
    <label for="token_number">Enter Token Number to Cancel:</label>
    <input type="number" name="token_number" min="1" max="50" required>
    <button type="submit">Cancel Token</button>
</
