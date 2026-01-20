<?php
session_start();
include '../config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['student_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

$sender_id = $_SESSION['student_id'];
$receiver_id = $_POST['receiver_id'] ?? null;

if (!$receiver_id) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit();
}

$stmt = $conn->prepare("DELETE FROM friend_requests WHERE sender_id = ? AND receiver_id = ? AND status = 'pending'");
$stmt->bind_param("ss", $sender_id, $receiver_id);
if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to cancel request']);
}
?>