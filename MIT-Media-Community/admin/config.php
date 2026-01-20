<?php
// Database configuration
$servername = "sql307.infinityfree.com"; // MySQL Hostname
$username = "if0_34879208";             // MySQL Username
$password = "0DblAsrVr0RW5m";           // MySQL Password
$database = "if0_34879208_mitmedia";    // Database Name

// Create a connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    // echo "Database connected successfully"; // Uncomment for testing
}
?>
