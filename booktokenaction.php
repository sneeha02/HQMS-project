<?php
include 'db.php';
session_start();
$user_id = $_SESSION['user_id'] ?? null;


$current_date = date("Y-m-d");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $token_number = intval($_POST['token_number']);

    
    $check = $conn->query("SELECT status, token_id FROM token WHERE token_number = '$token_number' AND date = '$current_date'");

    if ($check->num_rows > 0) {
        $row = $check->fetch_assoc();
        if ($row['status'] == 'available') {
           $tokenId =  $row['token_id'];
        
            $bookingSql = "INSERT INTO booking(patient_id, token_id) VALUES('$user_id', '$tokenId')";
            mysqli_query($conn, $bookingSql);
           
            $sql = "UPDATE token SET status = 'booked' WHERE token_number = '$token_number' AND date = '$current_date'";

            if ($conn->query($sql) === TRUE) {
                echo "Token $token_number successfully booked!";
            } else {
                echo "Error: " . $conn->error;
            }
        } else {
            echo "Token $token_number is already booked.";
        }
    } else {
        echo "Invalid token number or the token has already been booked for today.";
    }
}

$conn->close();
?>
