<?php
include 'db.php';
session_start();

$current_date = date("Y-m-d");

$result = $conn->query("SELECT token_number, status FROM token WHERE date = '$current_date'");

$tokens = [];
while ($row = $result->fetch_assoc()) {
    $tokens[$row['token_number']] = $row['status'];
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Token</title>
    <link rel="stylesheet" href="style.css">
    <style>
    body {
    font-family: Arial, sans-serif;
    text-align: center;
    margin: 20px;
}

h1 {
    font-size: 2em;
    margin-bottom: 20px;
}

.seat-container {
    display: grid;
    grid-template-columns: repeat(10, 1fr);  /* 10 seats per row */
    gap: 10px;
    justify-content: center;
}

button {
    padding: 10px;
    font-size: 1.2em;
    cursor: pointer;
    border: none;
    border-radius: 5px;
}

.available {
    background-color: #4CAF50;  /* Green for available */
    color: white;
}

.booked {
    background-color: #f44336;  /* Red for booked */
    color: white;
    cursor: not-allowed;
}

button:disabled {
    background-color: #f44336;  /* Red for booked */
}
</style>
</head>
<body>
    <h1>Choose a Token to Book</h1>
    <form method="POST" action="booktokenaction.php">
        <div class="seat-container">
            <?php for ($i = 1; $i <= 50; $i++): ?>
                <button type="submit" name="token_number" value="<?php echo $i; ?>"
                    class="seat <?php echo (isset($tokens[$i]) && $tokens[$i] == 'booked') ? 'booked' : 'available'; ?>"
                    <?php echo (isset($tokens[$i]) && $tokens[$i] == 'booked') ? 'disabled' : ''; ?>>
                    <?php echo $i; ?>
                </button>
            <?php endfor; ?>
        </div>
    </form>
</body>
</html>
