<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include '../config.php';
header('Content-Type: application/json');

// Check login
if (!isset($_SESSION['student_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'User not logged in']);
    exit();
}

$student_id = $_SESSION['student_id'];
$message = isset($_POST['message']) ? trim($_POST['message']) : '';
$media_path = '';
$media_type = null;

if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
    $file_tmp = $_FILES['file']['tmp_name'];
    $file_name = $_FILES['file']['name'];
    $file_type = mime_content_type($file_tmp);
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $file_size = $_FILES['file']['size'];
    $max_size = 5 * 1024 * 1024; // 5MB

    // MIME types and fallback extensions
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'video/mp4', 'audio/mpeg', 'application/pdf'];
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'mp4', 'mp3', 'pdf'];

    // Check for valid type or extension and size
    if ((!in_array($file_type, $allowed_types) && !in_array($file_ext, $allowed_extensions)) || $file_size > $max_size) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid file type or size']);
        exit();
    }

    $upload_dir = "../Uploads/chat/";
    $filename = time() . '_' . basename($file_name);
    $destination = $upload_dir . $filename;

    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    if (!move_uploaded_file($file_tmp, $destination)) {
        echo json_encode(['status' => 'error', 'message' => 'File upload failed']);
        exit();
    }

    // Update media path to use '/Uploads/chat/filename' format
    $media_path = '/Uploads/chat/' . $filename;

    // Determine media type
    if (str_starts_with($file_type, 'image') || in_array($file_ext, ['jpg', 'jpeg', 'png', 'gif'])) {
        $media_type = 'image';
    } elseif (str_starts_with($file_type, 'video') || $file_ext === 'mp4') {
        $media_type = 'video';
    } elseif (str_starts_with($file_type, 'audio') || $file_ext === 'mp3') {
        $media_type = 'audio';
    } elseif ($file_type === 'application/pdf' || $file_ext === 'pdf') {
        $media_type = 'pdf';
    } else {
        $media_type = 'file';
    }
}

// Prevent empty message and media
if (empty($message) && empty($media_path)) {
    echo json_encode(['status' => 'error', 'message' => 'Message and media both cannot be empty']);
    exit();
}

// Store message in DB
$stmt = $conn->prepare("INSERT INTO group_messages (student_id, message, media_path, message_type, created_at) VALUES (?, ?, ?, ?, NOW())");
$stmt->bind_param("ssss", $student_id, $message, $media_path, $media_type);

if ($stmt->execute()) {
    $message_id = $conn->insert_id;

    // Get user info
    $userQuery = $conn->prepare("SELECT full_name, profile_pic FROM users WHERE student_id = ?");
    $userQuery->bind_param("s", $student_id);
    $userQuery->execute();
    $userResult = $userQuery->get_result();
    $user = $userResult->fetch_assoc();

    // Return message data to frontend
    echo json_encode([
        'status' => 'success',
        'message' => [
            'id' => $message_id,
            'full_name' => htmlspecialchars($user['full_name']),
            'profile_pic' => htmlspecialchars($user['profile_pic']),
            'message' => $message,
            'media_path' => $media_path,
            'message_type' => $media_type,
            'timestamp' => date('Y-m-d H:i:s')
        ]
    ]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to send message']);
}

$stmt->close();
?>
