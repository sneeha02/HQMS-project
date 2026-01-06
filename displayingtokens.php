<?php
include 'db.php';

session_start();
$user_id = $_SESSION['user_id'] ?? null;

$currentUserToken = $conn->query("SELECT token_id FROM booking WHERE patient_id = '$user_id'");

$tokenIds = [];
if ($currentUserToken->num_rows > 0) {
    while ($row = $currentUserToken->fetch_assoc()) {
        $tokenIds[] = $row['token_id'];
    }
}
if (!empty($tokenIds)) {
    $tokenIdList = implode(",", $tokenIds);

    $result = $conn->query("SELECT * FROM token WHERE token_id IN ($tokenIdList)");
}
while ($row = $result->fetch_assoc()) {
    echo "Token: " . $row['token_number'] . " - Status: " . $row['status'] . "<br>";
}

$conn->close();
?>
