<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "2003";
$dbname = "logindb";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'])) {
    $userID = $_POST['user_id'];

    // Use prepared statement to prevent SQL injection
    $stmt = $conn->prepare("DELETE FROM `customer_table` WHERE `customer_id` = ?");
    $stmt->bind_param("i", $userID);

    if ($stmt->execute()) {
        echo "success"; // JavaScript is looking for this exact string
    } else {
        echo "Error removing user: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "No valid data received";
}

$conn->close();
?>
