<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if the user is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: https://dprdigitalinnovations.com/mit-media-community/login/");
    exit();
}

// Include your database connection
include '../config.php';  

// SQL query to fetch messages
$sql = "SELECT gm.message, gm.created_at AS timestamp, u.full_name, u.profile_pic, gm.media_path, gm.message_type
        FROM group_messages gm 
        JOIN users u ON gm.student_id = u.student_id 
        ORDER BY gm.created_at ASC";

// Execute the query and check for errors
$result = $conn->query($sql);
$messages = [];

if ($result === false) {
    echo json_encode(['status' => 'error', 'message' => 'Database query failed']);
    exit();
}

// Fetch all messages if available
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $messages[] = $row;
    }
} else {
    echo json_encode(['status' => 'success', 'messages' => []]);  // Return empty messages array if no messages found
    exit();
}

// Return the messages as a JSON response
echo json_encode(['status' => 'success', 'messages' => $messages]);

// Close the database connection
$conn->close();
?>
