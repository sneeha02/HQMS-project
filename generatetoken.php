<?php
include 'db.php';


$current_date = date("Y-m-d");


$result = $conn->query("SELECT COUNT(*) AS count FROM token WHERE date = '$current_date'");

$row = $result->fetch_assoc();

if ($row['count'] == 0) {
   
    for ($i = 1; $i <= 50; $i++) {
        $sql = "INSERT INTO token (token_number, date, status) VALUES ('$i', '$current_date', 'available')";
        $conn->query($sql);
    }
    echo "Tokens for today have been generated.";
} else {
    echo "Tokens for today already exist.";
}

$conn->close();
?>
