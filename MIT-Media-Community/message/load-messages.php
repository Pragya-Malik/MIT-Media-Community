<?php
session_start();
include '../../config/db.php';

$student_id = $_SESSION['student_id'];
$receiver = $_GET['receiver'];

$stmt = $conn->prepare("SELECT * FROM messages WHERE (sender_id=? AND receiver_id=?) OR (sender_id=? AND receiver_id=?) ORDER BY created_at ASC");
$stmt->bind_param("iiii", $student_id, $receiver, $receiver, $student_id);
$stmt->execute();
$result = $stmt->get_result();

$messages = [];
while ($row = $result->fetch_assoc()) {
    $messages[] = $row;
}
echo json_encode($messages);
?>
