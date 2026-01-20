<?php
session_start();
include '../config.php';

$data = json_decode(file_get_contents("php://input"), true);

if (isset($data['id']) && isset($_SESSION['student_id'])) {
    $id = intval($data['id']);

    // Only allow deleting your own messages
    $stmt = $conn->prepare("UPDATE group_messages SET deleted = 1 WHERE id = ? AND student_id = ?");
    $stmt->bind_param("ii", $id, $_SESSION['student_id']);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Not authorized or already deleted']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
}
?>
