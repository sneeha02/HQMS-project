<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["selected_token"])) {
    $token_id = $_POST["selected_token"];
  
  
    $today = date("Y-m-d");

    
    $update_sql = "UPDATE tokens SET status='booked' WHERE id=? AND issued_date = ?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("is", $token_id, $today);
    
    if ($stmt->execute() && $stmt->affected_rows > 0) {
        echo "Token booked successfully! <a href='available_tokens.php'>Go back</a>";
    } else {
        echo "Error: Token might already be booked.";
    }

    $stmt->close();
}

$conn->close();
?>
