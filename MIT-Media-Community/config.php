<?php
// Database configuration
$servername = "sql307.infinityfree.com"; // MySQL Hostname
$username = "if0_34879208";              // MySQL Username
$password = "0DblAsrVr0RW5m";            // MySQL Password
$database = "if0_34879208_mitmedia";     // Database Name

// Set PHP timezone to your local time
date_default_timezone_set('Asia/Kolkata'); // Change to your preferred timezone

// Create a connection
$conn = new mysqli($servername, $username, $password, $database);
$conn->set_charset("utf8mb4");


// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    // Set MySQL session timezone (IST = +05:30)
    $conn->query("SET time_zone = '+05:30'");
}
?>
