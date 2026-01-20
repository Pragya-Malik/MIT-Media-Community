<?php
include '../config.php';
session_start();

if (!isset($_SESSION['student_id']) || !isset($_POST['receiver_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
    exit;
}

$studentId = $_SESSION['student_id'];
$receiverId = $_POST['receiver_id'];

$stmt = $conn->prepare("UPDATE messages SET is_read = 1 WHERE sender_id = ? AND receiver_id = ?");
$stmt->bind_param("ss", $receiverId, $studentId);
$stmt->execute();
$stmt->close();

echo json_encode(['status' => 'success']);
?>