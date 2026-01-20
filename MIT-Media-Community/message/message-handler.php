<?php
session_start();
include '../../config/db.php';

$sender_id = $_SESSION['student_id'];
$receiver_id = $_POST['receiver'];
$message = $_POST['message'] ?? '';
$media_path = null;

if (!empty($_FILES['media']['name'])) {
    $file = $_FILES['media'];
    $target_dir = "uploads/messages/";
    if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
    $file_name = uniqid() . "_" . basename($file["name"]);
    $target_file = $target_dir . $file_name;
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        $media_path = "uploads/messages/" . $file_name;
    }
}

$stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message, media_path) VALUES (?, ?, ?, ?)");
$stmt->bind_param("iiss", $sender_id, $receiver_id, $message, $media_path);
$stmt->execute();

echo json_encode(["status" => "success"]);
?>
